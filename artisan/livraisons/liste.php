<?php
require_once '../../connexion.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../../login.php');
    exit();
}
$artisan_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT DISTINCT c.id, c.numero_commande, c.statut, c.date_commande, u.nom as client_nom,
           l.numero_suivi, l.statut_livraison as transporteur, l.date_expedition
    FROM commande c
    JOIN users u ON c.user_id = u.id
    JOIN commande_details cd ON c.id = cd.commande_id
    JOIN produits p ON cd.produit_id = p.id
    LEFT JOIN livraisons l ON c.id = l.commande_id
    WHERE p.id_artisan = ? AND c.statut IN ('en cours de préparation', 'expédié', 'livré')
    ORDER BY c.date_commande DESC
");
$stmt->execute([$artisan_id]);
$commandes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi des livraisons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <div class="container-fluid px-4 py-4">
            <h1 class="h2 fw-bold"><i class="fas fa-truck me-2 text-warning"></i>Suivi des livraisons</h1>
            <p class="text-muted">Gérez les expéditions et numéros de suivi</p>
            <div class="table-responsive bg-white rounded-4 shadow-sm p-3">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr><th>N° commande</th><th>Client</th><th>Date</th><th>Statut</th><th>Suivi</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td>#<?= $cmd['numero_commande'] ?></td>
                            <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                            <td><?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></td>
                            <td><span class="badge bg-info"><?= ucfirst($cmd['statut']) ?></span></td>
                            <td>
                                <?php if ($cmd['numero_suivi']): ?>
                                    <i class="fas fa-check-circle text-success"></i> <?= htmlspecialchars($cmd['transporteur']) ?> : <?= $cmd['numero_suivi'] ?>
                                <?php else: ?>
                                    <span class="text-muted">Non renseigné</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="mise-a-jour.php?id=<?= $cmd['id'] ?>" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                             </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>