<?php
require_once 'connexion.php';
try {
    $pdo = new PDO("mysql:host=sql201.infinityfree.com;dbname=if0_41828987_turath_db;charset=utf8", 'if0_41828987', 'FATTUjVo10b4a');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    
    // IMPORTANT : ajouter u.id AS artisan_id
    $query = "SELECT u.id AS artisan_id, u.nom, u.ville, ad.nom_boutique, ad.bio_historique, ad.avatar, ad.specialite 
              FROM users u 
              JOIN artisans_details ad ON u.id = ad.user_id 
              WHERE u.role = 'artisan' 
              ORDER BY u.date_inscription DESC";
    $stmt = $pdo->query($query);
    $artisans = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisans - Turath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Pour éviter que les liens ressemblent à des liens bleus */
        .btn-outline-primary, .btn-outline-secondary {
            text-decoration: none;
        }
        .card {
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>

<section class="py-5" style="background: linear-gradient(135deg, #8B4513 0%, #1a3a52 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 mb-2">Nos Artisans</h1>
        <p class="lead">Rencontrez les créateurs de l'artisanat marocain authentique</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php if (count($artisans) > 0): ?>
                <?php foreach ($artisans as $artisan): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
                            <div style="height: 120px; background: linear-gradient(135deg, #8B4513 0%, #D2B48C 100%);"></div>
                            <div class="card-body text-center">
                                <?php 
                                    $imagePath = !empty($artisan['avatar']) ? 'assets/uploads/avatars/' . $artisan['avatar'] : 'assets/img/default-profile.png';
                                ?>
                                <img src="<?= $imagePath ?>" class="rounded-circle mx-auto d-block" style="width: 100px; height: 100px; object-fit: cover; margin-top: -60px; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);" alt="avatar">
                                <h4 class="mt-3 fw-bold" style="color: #8B4513;"><?= htmlspecialchars($artisan['nom']) ?></h4>
                                <p class="text-secondary fw-600 mb-1"><?= htmlspecialchars($artisan['nom_boutique']) ?></p>
                                <p class="text-muted small text-justify" style="height: 60px; overflow: hidden;">
                                    <?= !empty($artisan['bio_historique']) ? htmlspecialchars(substr($artisan['bio_historique'], 0, 120)) . '...' : "Artisan passionné par l'art traditionnel marocain." ?>
                                </p>
                                <div class="mb-3">
                                    <span class="badge bg-warning text-dark me-2"><?= htmlspecialchars($artisan['ville']) ?></span>
                                    <span class="badge bg-info text-white"><?= htmlspecialchars($artisan['specialite']) ?></span>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="produits_artisan.php?id=<?= $artisan['artisan_id'] ?>" class="btn btn-sm btn-outline-primary flex-grow-1">Voir produits</a>
                                    <a href="contact_artisan.php?id=<?= $artisan['artisan_id'] ?>" class="btn btn-sm btn-outline-secondary flex-grow-1">Contacter</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Aucun artisan n'est encore inscrit.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5" style="background: linear-gradient(135deg, #1a3a52 0%, #0d1b2a 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-3">Êtes-vous un artisan?</h2>
        <p class="lead mb-4">Rejoignez notre plateforme et partagez vos créations avec le monde entier</p>
        <a href="devenir-artisan.php" class="btn btn-warning btn-lg fw-bold">Devenir vendeur</a>
    </div>
</section>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>