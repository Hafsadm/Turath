<?php
require_once 'connexion.php';

// Activer les erreurs PDO pour voir les problèmes SQL (à désactiver en production)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Récupérer les catégories
$categories_stmt = $pdo->query("SELECT * FROM categories");
$categories_liste = $categories_stmt->fetchAll();

// 2. Filtres sécurisés
$selected_cats = isset($_GET['categories']) && is_array($_GET['categories']) ? $_GET['categories'] : [];
$max_price = isset($_GET['prix_max']) ? (int)$_GET['prix_max'] : 10000;
$selected_region = isset($_GET['region']) ? trim($_GET['region']) : '';

// 3. Construction de la requête SQL (avec les bons noms de colonnes)
$sql = "SELECT p.*, u.nom as nom_artisan, u.ville, c.nom as categorie_nom
        FROM produits p 
        JOIN users u ON p.id_artisan = u.id 
        JOIN categories c ON p.id_categorie = c.id 
        WHERE 1=1";

$params = [];

// Filtre prix
$sql .= " AND p.prix <= ?";
$params[] = $max_price;

// Filtre catégories
if (!empty($selected_cats)) {
    $placeholders = implode(',', array_fill(0, count($selected_cats), '?'));
    $sql .= " AND p.id_categorie IN ($placeholders)";
    foreach ($selected_cats as $cat_id) {
        $params[] = (int)$cat_id;
    }
}

// Filtre région
if (!empty($selected_region)) {
    $sql .= " AND u.ville = ?";
    $params[] = $selected_region;
}

$sql .= " ORDER BY p.id DESC";

// Exécution
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $produits = $stmt->fetchAll();
} catch (PDOException $e) {
    // En développement : afficher l'erreur
    die("Erreur SQL : " . $e->getMessage() . "<br>Requête : " . $sql);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Turath</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</head>
<body>
    <?php include 'nav.php'; ?>

    <section class="py-5 bg-dark text-white text-center" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/products.png') center/cover;">
        <div class="container">
            <h1 class="display-4 fw-bold" >Catalogue Turath</h1>
            <p class="lead">L'artisanat marocain, de l'artisan directement chez vous.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <form method="GET" action="Produits.php" id="filterForm">
                        <div class="card border-0 shadow-sm p-3 rounded-4">
                            <h5 class="fw-bold mb-4 text-primary"><i class="fas fa-filter me-2"></i>Filtres</h5>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Catégories</h6>
                                <?php foreach($categories_liste as $cat): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="categories[]" 
                                           value="<?= $cat['id'] ?>" id="cat<?= $cat['id'] ?>"
                                           <?= in_array($cat['id'], $selected_cats) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="cat<?= $cat['id'] ?>">
                                        <?= htmlspecialchars($cat['nom']) ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <hr>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Prix Max : <span id="priceLabel" class="text-primary"><?= $max_price ?></span> DH</h6>
                                <input type="range" class="form-range" name="prix_max" min="0" max="10000" step="100" 
                                       value="<?= $max_price ?>" id="priceRange">
                            </div>

                            <hr>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Région</h6>
                                <select class="form-select" name="region">
                                    <option value="">Toutes les régions</option>
                                    <option value="Fès" <?= $selected_region == 'Fès' ? 'selected' : '' ?>>Fès</option>
                                    <option value="Marrakech" <?= $selected_region == 'Marrakech' ? 'selected' : '' ?>>Marrakech</option>
                                    <option value="Béni Mellal" <?= $selected_region == 'Béni Mellal' ? 'selected' : '' ?>>Béni Mellal</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill mb-2">Filtrer</button>
                            <a href="Produits.php" class="btn btn-outline-secondary w-100 rounded-pill">Réinitialiser</a>
                        </div>
                    </form>
                </div>

                <div class="col-lg-9">
                    <div class="row g-4">
                        <?php if(count($produits) > 0): ?>
                            <?php foreach($produits as $p): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm product-card">
                                    <div class="position-relative">
                                        <?php 
                                        $imagePath = 'assets/uploads/produits/' . htmlspecialchars($p['image_url']);
                                        if (!file_exists($imagePath) || empty($p['image_url'])) {
                                            $imagePath = 'assets/images/default-product.jpg';
                                        }
                                        ?>
                                        <img src="<?= $imagePath ?>" class="card-img-top object-fit-cover" style="height: 250px;" alt="...">
                                        <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm"><?= htmlspecialchars($p['categorie_nom']) ?></span>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($p['nom_produit']) ?></h5>
                                        <p class="text-muted small mb-2">Par : <span class="text-primary fw-600"><?= htmlspecialchars($p['nom_artisan']) ?></span></p>
                                        <p class="card-text text-muted small text-truncate-2"><?= htmlspecialchars($p['description']) ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="h5 fw-bold mb-0 text-dark"><?= number_format($p['prix'], 2) ?> DH</span>
                                            <button onclick="ajouterAuPanier(<?= $p['id'] ?>)" class="btn btn-primary btn-sm rounded-circle" title="Ajouter au panier" style="width: 35px; height: 35px;">
                                                <i class="fas fa-shopping-cart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5">
                                <img src="assets/images/empty.svg" width="150" class="mb-3 opacity-50">
                                <p class="lead text-muted">Aucun produit ne correspond à vos critères.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                const badge = document.getElementById('cartCountBadge');
                if (badge) {
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'inline-block' : 'none';
                }
                alert(data.message);
            } else {
                alert('Erreur : ' + data.message);
            }
        })
        .catch(error => console.error('Erreur:', error));
    }
    </script>
</body>
</html>