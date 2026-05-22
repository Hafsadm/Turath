<?php
session_start();
require_once 'connexion.php';

// 1. Récupération du slug depuis l'URL
if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    header('Location: blog.php');
    exit();
}

$slug = $_GET['slug'];

// 2. Requête pour récupérer l'article et les infos de l'auteur (artisan)
$query = $pdo->prepare("
    SELECT 
        b.*, 
        u.nom, 
        u.prenom, 
        ad.bio_historique, 
        ad.avatar
    FROM blog_articles b
    -- 1. On lie l'article à l'utilisateur (auteur_id -> id)
    JOIN users u ON b.auteur_id = u.id
    -- 2. On lie l'utilisateur à ses détails d'artisan (id -> user_id)
    LEFT JOIN artisans_details ad ON u.id = ad.user_id
    WHERE b.slug = ?
");
$query->execute([$slug]);
$article = $query->fetch();

// Si l'article n'existe pas
if (!$article) {
    header('Location: blog.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titre']) ?> - Turath</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'nav.php'; ?>  

    <!-- Article Header -->
    <header class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="display-4 fw-bold mb-3" style="color: #8B4513;"><?= htmlspecialchars($article['titre']) ?></h1>
                    <div class="d-flex justify-content-center align-items-center gap-3">
                        <span class="badge bg-warning text-dark px-3">Artisanat</span>
                        <span class="text-muted">
                            <i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($article['date_publication'])) ?>
                        </span>
                        <span class="text-muted">
                            <i class="far fa-user"></i> Par <?= htmlspecialchars($article['nom'] . ' ' . $article['prenom']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <?php if ($article['image_fond']): ?>
    <section class="py-0">
        <div class="container">
            <img src="assets/uploads/blog/<?= $article['image_fond'] ?>" 
                 class="img-fluid w-100 rounded-4 shadow-sm" 
                 style="max-height: 600px; object-fit: cover; margin-top: -30px;" 
                 alt="<?= htmlspecialchars($article['titre']) ?>">
        </div>
    </section>
    <?php endif; ?>

    <!-- Article Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <article class="article-body fs-5" style="line-height: 1.8; text-align: justify;">
                        <!-- On affiche le contenu HTML généré par TinyMCE -->
                        <?= $article['contenu'] ?>
                    </article>

                    <!-- Author Info Card -->
                    <div class="card border-0 bg-white shadow-sm mt-5 p-4 rounded-4">
                        <div class="d-flex align-items-center">
                            <?php 
                                $author_img = !empty($article['avatar']) ? "assets/uploads/avatars/" . $article['avatar'] : "https://ui-avatars.com/api/?name=" . urlencode($article['nom']) . "&background=8B4513&color=fff";
                            ?>
                            <img src="<?= $author_img ?>" class="rounded-circle me-4 shadow-sm" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #f8f9fa;">
                            <div>
                                <h5 class="fw-bold mb-1">Écrit par <?= htmlspecialchars($article['nom'] . ' ' . $article['prenom']) ?></h5>
                                <p class="text-muted small mb-2">Artisan partenaire Turath</p>
                                <p class="text-muted small mb-0">
                                    <?= !empty($article['bio']) ? htmlspecialchars($article['bio_historique']) : "Passionné par l'artisanat marocain et la transmission de notre héritage culturel." ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="blog.php" class="btn btn-outline-dark rounded-pill px-4">
                            <i class="fas fa-chevron-left me-2"></i> Retour au blog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>