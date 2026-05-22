<?php
require_once 'connexion.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les commandes
$stmt = $pdo->prepare("
    SELECT c.*, 
           (SELECT COUNT(*) FROM commande_details WHERE commande_id = c.id) as nb_produits,
           (SELECT SUM(prix_unitaire * quantite) FROM commande_details WHERE commande_id = c.id) as total
    FROM commande c
    WHERE c.user_id = ?
    ORDER BY c.date_commande DESC
");
$stmt->execute([$user_id]);
$commandes = $stmt->fetchAll();

// Pour debug (à supprimer en production) : afficher le nombre de commandes trouvées
// echo "<!-- Nombre de commandes : " . count($commandes) . " -->";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes commandes - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #FFF8F0; }
        .card-commande { border: none; border-radius: 20px; transition: 0.2s; margin-bottom: 1rem; }
        .card-commande:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .badge-statut { font-size: 0.8rem; padding: 5px 12px; border-radius: 30px; }
    </style>
</head>
<body>
<?php require_once 'nav.php'; ?>
<div class="container py-5">
    <h1 class="fw-bold mb-4"><i class="fas fa-history me-2 text-warning"></i>Mes commandes</h1>
    <?php if (empty($commandes)): ?>
        <div class="alert alert-light text-center py-5">
            <i class="fas fa-box-open fa-3x mb-3 text-muted"></i><br>
            Vous n'avez encore passé aucune commande.
        </div>
    <?php else: ?>
        <?php foreach ($commandes as $cmd): ?>
            <div class="card card-commande shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <h5 class="fw-bold mb-0">#<?= htmlspecialchars($cmd['numero_commande']) ?></h5>
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></small>
                        </div>
                        <div class="col-md-3">
                            <span class="badge-statut bg-<?= 
                                $cmd['statut'] == 'livré' ? 'success' : 
                                ($cmd['statut'] == 'expédié' ? 'info' : 
                                ($cmd['statut'] == 'en cours de préparation' ? 'warning' : 'secondary')) 
                            ?> text-dark">
                                <?= ucfirst($cmd['statut']) ?>
                            </span>
                        </div>
                        <div class="col-md-3">
                            <strong><?= number_format($cmd['total'], 2) ?> DH</strong><br>
                            <small><?= $cmd['nb_produits'] ?> article(s)</small>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <a href="suivi_commande.php?id=<?= $cmd['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill">
                                <i class="fas fa-eye me-1"></i> Suivre
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>