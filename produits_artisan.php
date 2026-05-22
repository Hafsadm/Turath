<?php
require_once 'connexion.php';

$artisan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$artisan_id) {
    header('Location: artisans.php');
    exit();
}

// Infos artisan
$stmt = $pdo->prepare("SELECT nom, ville FROM users WHERE id = ? AND role = 'artisan'");
$stmt->execute([$artisan_id]);
$artisan = $stmt->fetch();
if (!$artisan) {
    die("Artisan introuvable.");
}

// Récupérer les produits
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id_artisan = ? AND stock > 0 ORDER BY id DESC");
$stmt->execute([$artisan_id]);
$produits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits de <?= htmlspecialchars($artisan['nom']) ?> - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .btn-primary {
            background-color: #8B4513;
            border-color: #8B4513;
        }
        .btn-primary:hover {
            background-color: #D2691E;
            border-color: #D2691E;
        }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container py-5">
    <div class="mb-4">
        <a href="artisans.php" class="btn btn-outline-secondary">&larr; Retour aux artisans</a>
        <h1 class="mt-3">Produits de <?= htmlspecialchars($artisan['nom']) ?></h1>
        <p class="text-muted"><?= htmlspecialchars($artisan['ville']) ?></p>
    </div>
    <?php if (empty($produits)): ?>
        <div class="alert alert-info">Cet artisan n'a pas encore de produits disponibles.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($produits as $prod): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="assets/uploads/produits/<?= htmlspecialchars($prod['image_url']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($prod['nom_produit']) ?></h5>
                        <p class="card-text small"><?= htmlspecialchars(substr($prod['description'], 0, 100)) ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-primary"><?= number_format($prod['prix'], 2) ?> DH</span>
                            <button onclick="ajouterAuPanier(<?= $prod['id'] ?>)" class="btn btn-sm btn-primary rounded-circle" title="Ajouter au panier" style="width: 35px; height: 35px;">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>

<script>
function ajouterAuPanier(idProduit) {
    const formData = new FormData();
    formData.append('id', idProduit);

    fetch('ajax/ajouter_panier.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le badge dans la navbar
            const badge = document.getElementById('cartCountBadge');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = data.count > 0 ? 'inline-block' : 'none';
            }
            // Optionnel : alerte légère (décommente si besoin)
            // alert(data.message);
        } else {
            console.error('Erreur:', data.message);
        }
    })
    .catch(error => console.error('Erreur réseau:', error));
}
</script>
</body>
</html>