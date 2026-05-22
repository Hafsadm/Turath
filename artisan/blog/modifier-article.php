<?php
require_once '../../connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../../login.php');
    exit();
}

$artisan_id = $_SESSION['user_id'];
$id_article = $_GET['id'] ?? 0;
$error = '';

// Récupération de l'article
$stmt = $pdo->prepare("SELECT * FROM blog_articles WHERE id = ? AND auteur_id = ?");
$stmt->execute([$id_article, $artisan_id]);
$article = $stmt->fetch();

if (!$article) {
    header("Location: articles.php");
    exit();
}

function createSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = $_POST['contenu'];
    $new_slug = createSlug($titre);
    
    // Gestion image
    $image_name = $article['image_fond'];
    if (isset($_FILES['image_fond']) && $_FILES['image_fond']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image_fond']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            // Supprimer l'ancienne image si existante
            if ($image_name && file_exists("../../assets/uploads/blog/" . $image_name)) {
                unlink("../../assets/uploads/blog/" . $image_name);
            }
            $image_name = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image_fond']['tmp_name'], "../../assets/uploads/blog/" . $image_name);
        } else {
            $error = "Format d'image non valide.";
        }
    }
    
    if (empty($error)) {
        $update = $pdo->prepare("UPDATE blog_articles SET titre = ?, slug = ?, contenu = ?, image_fond = ? WHERE id = ? AND auteur_id = ?");
        $update->execute([$titre, $new_slug, $contenu, $image_name, $id_article, $artisan_id]);
        header("Location: articles.php?msg=updated");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier article - Turath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../artisan/style.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#contenu',
            plugins: 'advlist autolink lists link image charmap preview anchor',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link',
            height: 400
        });
    </script>
</head>
<body class="bg-light">
<div class="d-flex">
    <?php require_once '../../artisan/Nav.php'; ?>
    <div class="main-content">
        <div class="container py-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h2 class="h4 fw-bold"><i class="fas fa-edit text-warning me-2"></i>Modifier l'article</h2>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Titre</label>
                            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($article['titre']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image de fond actuelle</label>
                            <?php if ($article['image_fond']): ?>
                                <div class="mb-2">
                                    <img src="../../assets/uploads/blog/<?= htmlspecialchars($article['image_fond']) ?>" style="max-height: 150px; border-radius: 12px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image_fond" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Laissez vide pour conserver l'image actuelle.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contenu</label>
                            <textarea name="contenu" id="contenu" rows="10"><?= htmlspecialchars($article['contenu']) ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning rounded-pill px-4"><i class="fas fa-save me-1"></i> Mettre à jour</button>
                            <a href="articles.php" class="btn btn-outline-secondary rounded-pill">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>