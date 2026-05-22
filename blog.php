<?php
require_once 'connexion.php';
// Récupération des articles de blog
try {
    $query_blog = $pdo->prepare("SELECT * FROM blog_articles ORDER BY date_publication DESC");
    $query_blog->execute();
    $articles = $query_blog->fetchAll();
} catch (PDOException $e) {
    $articles = [];
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Blog - Patrimoine artisanal marocain - Turath">
    <title>Blog - Turath</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
 <?php include 'nav.php'; ?>

    <!-- Page Header -->
    <section class="py-5" style="background: linear-gradient(135deg, #8B4513 0%, #1a3a52 100%); color: white;">
        <div class="container text-center">
            <h1 class="display-4 mb-2">Blog Turath</h1>
            <p class="lead">Découvrez les histoires, traditions et techniques de l'artisanat marocain</p>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Main Blog Posts -->
                <div class="col-lg-8">
                    
                    <?php if (!empty($articles)): ?>
                        <?php foreach ($articles as $article): ?>
                            <article class="card border-0 shadow-sm mb-5" style="border-radius: 12px; overflow: hidden;">
                                <?php 
                                    $img_url = !empty($article['image_fond']) ? "assets/uploads/blog/" . $article['image_fond'] : "https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?w=800&h=400&fit=crop";
                                ?>
                                <img src="<?= $img_url ?>" class="card-img-top" alt="<?= htmlspecialchars($article['titre']) ?>" style="height: 350px; object-fit: cover;">
                                
                                <div class="card-body p-4">
                                    <div class="mb-3 d-flex align-items-center">
                                        <span class="badge bg-primary px-3">Tradition</span>
                                        <span class="text-muted small ms-3">
                                            <i class="far fa-calendar-alt me-1"></i> 
                                            <?= date('d M Y', strtotime($article['date_publication'])) ?>
                                        </span>
                                    </div>
                                    
                                    <h2 class="card-title h3 fw-bold mb-3"><?= htmlspecialchars($article['titre']) ?></h2>
                                    
                                    <p class="card-text text-muted">
                                        <?= substr(strip_tags($article['contenu']), 0, 250) ?>...
                                    </p>
                                    
                                    <a href="article.php?slug=<?= $article['slug'] ?>" class="btn btn-outline-primary">
                                        Lire la suite <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">Aucun article n'a été publié pour le moment.</div>
                    <?php endif; ?>

                </div>

                <!-- Sidebar (Widgets) -->
                <div class="col-lg-4">
                    <!-- Search Widget -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Rechercher</h5>
                            <form action="recherche.php" method="GET">
                                <div class="input-group">
                                    <input type="text" name="q" class="form-control" placeholder="Chercher...">
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Recent Posts Widget Dynamic -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">Articles Récents</h5>
                            <ul class="list-unstyled">
                                <?php 
                                // On prend les 3 premiers pour la sidebar
                                $recent_articles = array_slice($articles, 0, 3);
                                foreach ($recent_articles as $recent): 
                                ?>
                                    <li class="mb-3 pb-2 border-bottom">
                                        <a href="article.php?slug=<?= $recent['slug'] ?>" class="text-decoration-none text-dark fw-bold" style="font-size: 0.9rem;">
                                            <?= htmlspecialchars($recent['titre']) ?>
                                        </a><br>
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($recent['date_publication'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>