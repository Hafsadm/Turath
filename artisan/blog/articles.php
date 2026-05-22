<?php
require_once '../../connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../login.php');
    exit();
}

$artisan_id = $_SESSION['user_id'];

// Récupération des articles de l'artisan
$stmt = $pdo->prepare("SELECT * FROM blog_articles WHERE auteur_id = ? ORDER BY date_publication DESC");
$stmt->execute([$artisan_id]);
$articles = $stmt->fetchAll();

// Gestion suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id_article = $_GET['supprimer'];
    $del = $pdo->prepare("DELETE FROM blog_articles WHERE id = ? AND auteur_id = ?");
    $del->execute([$id_article, $artisan_id]);
    header("Location: articles.php?msg=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes articles - Blog Artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .article-card {
            border: none;
            border-radius: 24px;
            transition: all 0.2s ease;
            background: white;
            overflow: hidden;
        }
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -12px rgba(0,0,0,0.1);
        }
        .article-img {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }
        .badge-date {
            background: #f8f9fa;
            color: #6c757d;
            font-size: 0.7rem;
            padding: 5px 10px;
            border-radius: 30px;
        }
        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <div class="container-fluid px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold"><i class="fas fa-feather-alt text-warning me-2"></i>Mes articles</h1>
                    <p class="text-muted">Partagez votre savoir-faire, vos histoires artisanales</p>
                </div>
                <a href="ajouter-article.php" class="btn btn-warning rounded-pill shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i>Écrire un article
                </a>
            </div>

            <?php if (empty($articles)): ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h4 class="fw-light">Aucun article pour l'instant</h4>
                    <p class="text-muted">Publiez votre premier article et valorisez votre métier.</p>
                    <a href="ajouter-article.php" class="btn btn-outline-warning rounded-pill mt-2">Commencer</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($articles as $article): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="article-card shadow-sm">
                            <?php if (!empty($article['image_fond'])): ?>
    <img src="../../assets/uploads/blog/<?= $article['image_fond'] ?>" class="article-img" alt="<?= htmlspecialchars($article['titre']) ?>">
<?php else: ?>
    <div class="article-img bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center">
        <i class="fas fa-image fa-3x text-muted"></i>
    </div>
<?php endif; ?>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold mb-0"><?= htmlspecialchars($article['titre']) ?></h5>
                                    <span class="badge-date"><i class="far fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($article['date_publication'])) ?></span>
                                </div>
                                <p class="text-muted small"><?= htmlspecialchars(mb_substr(strip_tags($article['contenu']), 0, 100)) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="modifier-article.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        <i class="fas fa-edit me-1"></i> Modifier
                                    </a>
                                    <a href="articles.php?supprimer=<?= $article['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Supprimer cet article ?')">
                                        <i class="fas fa-trash-alt me-1"></i> Supprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
<script>
    alert('Article supprimé avec succès.');
</script>
<?php endif; ?>
</body>
</html>