<?php
require_once '../../connexion.php';

// 1. Vérification de session et de l'ID
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: liste_commandes.php');
    exit();
}

$id_commande = $_GET['id'];
$id_artisan_connecte = $_SESSION['user_id'];

try {
    // 2. Récupérer les infos générales (On garde les infos client et paiement)
    $stmt = $pdo->prepare("
        SELECT c.*, u.nom as client_nom, u.email as client_email, 
               p.mode_paiement, p.statut_paiement, p.transaction_id
        FROM commande c
        JOIN users u ON c.user_id = u.id
        LEFT JOIN paiements p ON c.id = p.commande_id
        WHERE c.id = ?
    ");
    $stmt->execute([$id_commande]);
    $commande = $stmt->fetch();

    if (!$commande) {
        die("Commande introuvable.");
    }

    // 3. Récupérer UNIQUEMENT les produits de CET artisan dans cette commande
    $stmt_items = $pdo->prepare("
        SELECT cd.*, p.nom_produit 
        FROM commande_details cd
        JOIN produits p ON cd.produit_id = p.id
        WHERE cd.commande_id = ? AND p.id_artisan = ?
    ");
    $stmt_items->execute([$id_commande, $id_artisan_connecte]);
    $articles = $stmt_items->fetchAll();

    // Calcul du total pour cet artisan précisément
    $total_artisan = 0;
    foreach ($articles as $item) {
        $total_artisan += $item['prix_unitaire'] * $item['quantite'];
    }

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Commande <?= $commande['numero_commande'] ?> - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">

    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .detail-card { background: white; border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
        .status-section { border-left: 5px solid #D2691E; padding-left: 20px; }
        .table thead { background-color: #f8f9fa; }
        .bg-success-subtle { background-color: #d1e7dd !important; }
        .bg-warning-subtle { background-color: #fff3cd !important; }
    </style>
</head>
<body>
     <div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> Erreur : <?= htmlspecialchars($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="container py-5">
    <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> Le statut a été mis à jour avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="liste_commandes.php" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="fas fa-arrow-left me-1"></i> Retour à la liste
            </a>
            <h2 class="fw-bold mb-0">Commande #<?= $commande['numero_commande'] ?></h2>
            <p class="text-muted">Reçue le <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
        </div>
        <span class="badge bg-dark p-2 px-3 rounded-pill"><?= ucfirst($commande['statut']) ?></span>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card detail-card">
                <div class="card-body p-4">
                    <h5 class="mb-4 fw-bold"><i class="fas fa-box me-2 text-warning"></i>Mes articles à préparer</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix</th>
                                    <th class="text-center">Qté</th>
                                    <th class="text-end">Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($articles as $item): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($item['nom_produit']) ?></td>
                                    <td><?= number_format($item['prix_unitaire'], 2) ?> DH</td>
                                    <td class="text-center">x <?= $item['quantite'] ?></td>
                                    <td class="text-end fw-bold"><?= number_format($item['prix_unitaire'] * $item['quantite'], 2) ?> DH</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold fs-5 pt-3">Ma part totale :</td>
                                    <td class="text-end fw-bold fs-5 text-success pt-3"><?= number_format($total_artisan, 2) ?> DH</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card detail-card border-top border-warning border-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-truck me-2"></i>Suivi de la commande</h5>
                    <form action="update_statut.php" method="POST" class="row g-3 mt-1">
                        <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                        <div class="col-md-8">
                            <label class="small text-muted fw-bold">ÉTAT DE LA LIVRAISON</label>
                            <select name="nouveau_statut" class="form-select">
                                <option value="en attente" <?= $commande['statut'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="en cours de préparation" <?= $commande['statut'] == 'en cours de préparation' ? 'selected' : '' ?>>En cours de préparation</option>
                                <option value="expédié" <?= $commande['statut'] == 'expédié' ? 'selected' : '' ?>>Expédié (Colis confié)</option>
                                <option value="livré" <?= $commande['statut'] == 'livré' ? 'selected' : '' ?>>Livré / Terminé</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Actualiser</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card detail-card status-section">
                <div class="card-body">
                    <h5 class="mb-3 text-uppercase small fw-bold text-muted">Client & Livraison</h5>
                    <p class="mb-1 fw-bold fs-5"><?= htmlspecialchars($commande['client_nom']) ?></p>
                    <p class="mb-1"><i class="fas fa-phone me-2 text-muted"></i><?= $commande['telephone_livraison'] ?></p>
                    <p class="mb-3"><i class="fas fa-envelope me-2 text-muted"></i><?= $commande['client_email'] ?></p>
                    <hr>
                    <p class="mb-1 fw-bold text-muted small text-uppercase">Adresse de destination :</p>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($commande['adresse_livraison'])) ?></p>
                    <p class="fw-bold text-primary"><?= $commande['ville_livraison'] ?></p>
                </div>
            </div>

            <div class="card detail-card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3 text-uppercase small fw-bold text-muted">État du Paiement</h5>
                    
                    <div class="p-3 rounded mb-3 <?= $commande['statut_paiement'] == 'Payé' ? 'bg-success-subtle text-success border border-success' : 'bg-warning-subtle text-warning border border-warning' ?>">
                        <i class="fas <?= $commande['statut_paiement'] == 'Payé' ? 'fa-check-circle' : 'fa-clock' ?> me-2"></i>
                        <strong><?= $commande['statut_paiement'] ?></strong>
                    </div>

                    <p class="small mb-2"><strong>Mode :</strong> <?= htmlspecialchars($commande['mode_paiement']) ?></p>
                    
                    <?php if ($commande['transaction_id']): ?>
                        <p class="small text-muted mb-3"><strong>ID Transaction :</strong> <?= htmlspecialchars($commande['transaction_id']) ?></p>
                    <?php endif; ?>

                    <?php if ($commande['statut_paiement'] !== 'Payé' && $commande['mode_paiement'] === 'Paiement à la livraison'): ?>
                        <hr>
                        <form method="POST" action="../../action_paiement.php">
                            <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                            <button type="submit" name="valider_paiement" class="btn btn-sm btn-success w-100 py-2 fw-bold">
                                <i class="fas fa-money-bill-wave me-1"></i> Valider l'encaissement
                            </button>
                        </form>
                        <small class="text-muted d-block mt-2 text-center" style="font-size: 0.7rem;">
                            Confirmez dès que vous recevez l'argent.
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</body>
</html>