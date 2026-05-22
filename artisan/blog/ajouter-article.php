<?php
require_once '../../connexion.php';

// Activer l'affichage des erreurs (désactiver en production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Vérification artisan
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: /login.php');
    exit();
}

$artisan_id = $_SESSION['user_id'];
$error = '';

// Fonction slug
function createSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

// Gestion des chemins d'upload
$project_root = dirname(__DIR__, 2);
$upload_dir = $project_root . '/assets/uploads/blog/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = $_POST['contenu'];
    $slug = createSlug($titre);
    
    // Slug unique
    $check = $pdo->prepare("SELECT id FROM blog_articles WHERE slug = ? AND auteur_id = ?");
    $check->execute([$slug, $artisan_id]);
    if ($check->fetch()) {
        $slug .= '-' . time();
    }
    
    // Gestion image de fond (avec support JFIF)
    $image_name = null;
    if (isset($_FILES['image_fond']) && $_FILES['image_fond']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image_fond']['tmp_name'];
        $original_name = $_FILES['image_fond']['name'];
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
        if ($ext === 'jfif') $ext = 'jpg';
        if (in_array($ext, $allowed)) {
            $image_name = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
            $destination = $upload_dir . $image_name;
            if (!move_uploaded_file($tmp_name, $destination)) {
                $error = "Erreur lors de l'upload de l'image.";
            }
        } else {
            $error = "Format d'image non supporté. Utilisez JPG, JPEG, PNG, WEBP ou JFIF.";
        }
    }
    
    if (empty($error)) {
        $insert = $pdo->prepare("INSERT INTO blog_articles (auteur_id, titre, slug, contenu, image_fond) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$artisan_id, $titre, $slug, $contenu, $image_name]);
        header("Location: articles.php?msg=created");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel article - Turath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    
    <!-- TinyMCE : chargement avec gestion d'erreur -->
    <script src="https://cdn.tiny.cloud/1/p62u7ssvt0w83p6jqqpes79aip3adqdst3g7qzxgtjmlg4vz/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        /* Masque les notifications d'erreur d'API pour ne pas bloquer l'utilisateur */
        .tox-notification, .tox-notification--warning, .tox-notification--error {
            display: none !important;
        }
        /* Fallback : si l'éditeur ne s'affiche pas, le textarea normal reste visible */
        #contenu {
            width: 100%;
            min-height: 300px;
        }
    </style>
    <script>
        // Fonction d'initialisation avec fallback
        function initEditor() {
            if (typeof tinymce !== 'undefined') {
                tinymce.init({
                    selector: '#contenu',
                    plugins: 'advlist autolink lists link image charmap preview anchor',
                    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link',
                    height: 400,
                    promotion: false,
                    license_key: 'gpl'
                }).catch(e => {
                    console.warn('TinyMCE init failed', e);
                    showFallbackMessage();
                });
            } else {
                showFallbackMessage();
            }
        }
        
        function showFallbackMessage() {
            let msgDiv = document.getElementById('tinymce-fallback-msg');
            if (msgDiv) msgDiv.classList.remove('d-none');
            // Le textarea est déjà présent, l'utilisateur peut l'utiliser normalement
        }
        
        // Attendre le chargement complet
        window.addEventListener('load', function() {
            // Petite pause pour laisser le script se charger
            setTimeout(initEditor, 300);
        });
    </script>
</head>
<body class="bg-light">
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <div class="container py-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h2 class="h4 fw-bold"><i class="fas fa-pen-fancy text-warning me-2"></i>Rédiger un article</h2>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <div id="tinymce-fallback-msg" class="alert alert-warning d-none">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        L'éditeur enrichi n'a pas pu se charger (problème de clé API ou de domaine). Vous pouvez continuer à saisir votre texte dans le champ ci-dessous.
                    </div>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Titre de l'article</label>
                            <input type="text" name="titre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image de fond (bannière)</label>
                            <input type="file" name="image_fond" class="form-control" accept="image/jpeg,image/png,image/webp,image/jfif">
                            <div class="form-text">Formats acceptés : JPG, JPEG, PNG, WEBP, JFIF (converti en JPG).</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contenu</label>
                            <textarea name="contenu" id="contenu" rows="10" class="form-control"></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning rounded-pill px-4"><i class="fas fa-save me-1"></i> Publier</button>
                            <a href="articles.php" class="btn btn-outline-secondary rounded-pill px-4">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>