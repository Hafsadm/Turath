<?php
require_once '../../connexion.php';

// 1. Sécurité : Vérifier si l'artisan est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

$id_artisan_connecte = $_SESSION['user_id'];

try {
    $query = "
        SELECT 
            c.id,
            c.numero_commande, 
            SUM(cd.prix_unitaire * cd.quantite) as part_artisan, 
            c.statut as etat_commande, 
            c.date_commande,
            u.nom as client_nom,
            p.mode_paiement,
            p.statut_paiement
        FROM commande c
        JOIN users u ON c.user_id = u.id
        JOIN commande_details cd ON c.id = cd.commande_id
        JOIN produits pr ON cd.produit_id = pr.id
        LEFT JOIN paiements p ON c.id = p.commande_id
        WHERE pr.id_artisan = ?
        GROUP BY c.id
        ORDER BY c.date_commande DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id_artisan_connecte]);
    $commandes = $stmt->fetchAll();
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes - Turath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles spécifiques à cette page (complètent style.css) */
        :root { --gold-dark: #5f391e; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .table-container { background: white; border-radius: 15px; padding: 0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table thead { background-color: #f1f3f5; }
        .badge-paye { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .badge-attente { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .btn-view { border-radius: 8px; transition: 0.2s; }
        .btn-view:hover { background-color: var(--gold-dark); color: white; }
    </style>
</head>
<body>
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    
    <!-- === CORRECTION : AJOUT DE .main-content === -->
    <div class="main-content">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-box-open me-2 text-warning"></i>Mes Commandes
                    </h2>
                    <p class="text-muted small">Gestion des ventes de vos produits artisanaux</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark px-3 py-2"><?= count($commandes) ?> Commande(s) au total</span>
                    <a href="../dashboard.php" class="btn btn-sm btn-outline-secondary d-block mt-2">Retour au Dashboard</a>
                </div>
            </div>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">N° COMMANDE</th>
                                <th>CLIENT</th>
                                <th>DATE</th>
                                <th>MA PART</th>
                                <th>PAIEMENT</th>
                                <th>ÉTAT</th>
                                <th class="text-center">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($commandes)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block opacity-25"></i>
                                        Vous n'avez pas encore reçu de commandes.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($commandes as $cmd): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-primary">#<?= $cmd['numero_commande'] ?></span>
                                        </td>
                                        <td><div class="fw-bold"><?= htmlspecialchars($cmd['client_nom']) ?></div></td>
                                        <td class="small">
                                            <?= date('d/m/Y', strtotime($cmd['date_commande'])) ?><br>
                                            <span class="text-muted"><?= date('H:i', strtotime($cmd['date_commande'])) ?></span>
                                        </td>
                                        <td class="fw-bold text-success"><?= number_format($cmd['part_artisan'], 2) ?> DH</td>
                                        <td>
                                            <?php if ($cmd['statut_paiement'] === 'Payé'): ?>
                                                <span class="badge badge-paye rounded-pill"><i class="fas fa-check-circle me-1"></i>Payé</span>
                                            <?php else: ?>
                                                <span class="badge badge-attente rounded-pill"><i class="fas fa-clock me-1"></i>En attente</span>
                                            <?php endif; ?>
                                            <div class="x-small text-muted mt-1" style="font-size: 0.75rem;"><?= $cmd['mode_paiement'] ?></div>
                                        </td>
                                        <td><span class="badge bg-info text-dark rounded-pill px-3"><?= ucfirst($cmd['etat_commande']) ?></span></td>
                                        <td class="text-center">
                                            <a href="details_commande.php?id=<?= $cmd['id'] ?>" class="btn btn-sm btn-view btn-outline-dark px-3">
                                                <i class="fas fa-eye me-1"></i> Détails
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- === FIN CORRECTION === -->
</div>
</body>
</html>