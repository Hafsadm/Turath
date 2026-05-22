<?php
require_once '../connexion.php';

// 1. Vérification de session
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$artisan_id_connecte = $_SESSION['user_id'];
$nom_artisan = $_SESSION['user_nom'];

try {
    // 2. Calcul des statistiques ISOLÉES pour cet artisan uniquement
    
    // Nombre de produits appartenant à cet artisan (Utilisation de id_artisan)
    $stmt_prod = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE id_artisan = ?");
    $stmt_prod->execute([$artisan_id_connecte]);
    $total_produits = $stmt_prod->fetchColumn();

    // Nombre de commandes uniques contenant ses produits
    $stmt_count = $pdo->prepare("
        SELECT COUNT(DISTINCT cd.commande_id) 
        FROM commande_details cd
        JOIN produits p ON cd.produit_id = p.id
        WHERE p.id_artisan = ?
    ");
    $stmt_count->execute([$artisan_id_connecte]);
    $total_commandes = $stmt_count->fetchColumn();

    // Chiffre d'affaires (Somme de SA part uniquement)
    $stmt_ca = $pdo->prepare("
        SELECT SUM(cd.prix_unitaire * cd.quantite) 
        FROM commande_details cd
        JOIN produits p ON cd.produit_id = p.id
        JOIN commande c ON cd.commande_id = c.id
        WHERE p.id_artisan = ? AND c.statut != 'annulé'
    ");
    $stmt_ca->execute([$artisan_id_connecte]);
    $chiffre_affaires = $stmt_ca->fetchColumn() ?: 0;

    // 3. Récupérer les 5 dernières commandes (Uniquement sa part de gain)
    $stmt_recent = $pdo->prepare("
        SELECT 
            c.numero_commande, 
            c.statut, 
            u.nom AS client_nom, 
            c.date_commande,
            SUM(cd.prix_unitaire * cd.quantite) AS montant_artisan
        FROM commande c 
        JOIN users u ON c.user_id = u.id 
        JOIN commande_details cd ON c.id = cd.commande_id
        JOIN produits p ON cd.produit_id = p.id
        WHERE p.id_artisan = ?
        GROUP BY c.id 
        ORDER BY c.date_commande DESC 
        LIMIT 5
    ");
    $stmt_recent->execute([$artisan_id_connecte]);
    $commandes_recentes = $stmt_recent->fetchAll();

} catch (Exception $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Turath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #5f391e; --gold: #D2691E; }
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: #212529; position: fixed; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); }
        .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: #D2691E; background: rgba(255,255,255,0.05); border-radius: 5px; }
        .stat-card { border: none; border-radius: 15px; border-left: 5px solid; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="d-flex">
      <?php require_once 'Nav.php'; ?>

        <div class="main-content flex-grow-1">
            <nav class="navbar navbar-white bg-white border-bottom p-3 shadow-sm">
                <div class="container-fluid">
                    <span class="navbar-text fw-bold">
                        <i class="fas fa-hand-sparkles me-2 text-warning"></i>Bienvenue, <?= htmlspecialchars($nom_artisan) ?>
                    </span>
                </div>
            </nav>

            <div class="p-4">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">Vue d'ensemble</h1>
                </div>

                <div class="row">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card stat-card shadow-sm h-100 py-2" style="border-left-color: var(--gold);">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted">Ventes (Mes articles)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_commandes ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card stat-card shadow-sm h-100 py-2" style="border-left-color: #28a745;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted">Revenu Personnel</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($chiffre_affaires, 2) ?> DH</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card stat-card shadow-sm h-100 py-2" style="border-left-color: #17a2b8;">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-uppercase mb-1 text-muted">Produits en ligne</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_produits ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4 mt-3">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-history me-2"></i>Commandes récentes</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th class="ps-4">RÉFÉRENCE</th>
                                        <th>CLIENT</th>
                                        <th>MA PART (DH)</th>
                                        <th>STATUT</th>
                                        <th>DATE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($commandes_recentes)): ?>
                                        <tr><td colspan="5" class="text-center py-5 text-muted">Aucune activité enregistrée.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($commandes_recentes as $cmd): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold"><?= $cmd['numero_commande'] ?></td>
                                            <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                                            <td class="fw-bold text-success"><?= number_format($cmd['montant_artisan'], 2) ?></td>
                                            <td>
                                                <span class="badge rounded-pill bg-light text-dark border">
                                                    <?= ucfirst($cmd['statut']) ?>
                                                </span>
                                            </td>
                                            <td class="text-muted small"><?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>