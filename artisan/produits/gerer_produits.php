<?php
require_once '../../connexion.php';

// Activer l'affichage des erreurs temporairement (désactivez en production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. SÉCURITÉ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../../login.php');
    exit();
}

$artisan_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'liste';
$id_produit = $_GET['id'] ?? null;

// ========== GESTION ROBUSTE DES CHEMINS ==========
// Chemin physique absolu vers le dossier d'upload
$project_root = dirname(__DIR__, 2);
$upload_dir = $project_root . '/assets/uploads/produits/';

// Création automatique du dossier
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
    if (!file_exists($upload_dir . 'index.html')) {
        file_put_contents($upload_dir . 'index.html', '');
    }
}

// Chemin URL pour afficher les images
$script_name = $_SERVER['SCRIPT_NAME'];
$script_folder = dirname($script_name);
$web_root = dirname($script_folder, 3);
$web_path = rtrim($web_root, '/') . '/assets/uploads/produits/';

// En local, adapter si nécessaire
if (strpos($_SERVER['SERVER_NAME'], 'localhost') !== false || strpos($_SERVER['SERVER_NAME'], '127.0.0.1') !== false) {
    $web_path = '/Turath/assets/uploads/produits/';
}

// Fonction slug
function createSlug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9-]/', '-', $str);
    return rtrim(preg_replace('/-+/', '-', $str), '-');
}

// SUPPRESSION
if ($action === 'supprimer' && $id_produit) {
    $stmt = $pdo->prepare("SELECT image_url FROM produits WHERE id = ? AND id_artisan = ?");
    $stmt->execute([$id_produit, $artisan_id]);
    $old_img = $stmt->fetchColumn();
    if ($old_img && $old_img !== 'default.jpg') {
        $old_path = $upload_dir . $old_img;
        if (file_exists($old_path)) {
            unlink($old_path);
        }
    }
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ? AND id_artisan = ?");
    $stmt->execute([$id_produit, $artisan_id]);
    header("Location: gerer_produits.php?msg=deleted");
    exit();
}

// TRAITEMENT AJOUT / MODIFICATION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars($_POST['nom_produit']);
    $categorie = $_POST['id_categorie'];
    $desc = htmlspecialchars($_POST['description']);
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    $slug = createSlug($nom);

    $image_sql = "";
    $image_final = null;
    $params = [$categorie, $nom, $slug, $desc, $prix, $stock];

    // TRAITEMENT DE L'UPLOAD (corrigé pour accepter jfif, jpeg, etc.)
    $upload_error = null;
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image_url']['tmp_name'];
        $original_name = $_FILES['image_url']['name'];
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        
        // Extensions autorisées (inclut jfif)
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
        
        // Normalisation : jfif -> jpg pour compatibilité
        if ($ext === 'jfif') {
            $ext = 'jpg';
        }
        
        if (in_array($ext, $allowed)) {
            $new_name = "prod_" . time() . "_" . uniqid() . "." . $ext;
            $destination = $upload_dir . $new_name;

            if (move_uploaded_file($tmp_name, $destination)) {
                $image_sql = ", image_url = ?";
                $image_final = $new_name;
                // Supprimer l'ancienne image si modification
                if (isset($_POST['modifier_produit']) && !empty($produit_a_modifier['image_url']) && $produit_a_modifier['image_url'] !== 'default.jpg') {
                    $old_file = $upload_dir . $produit_a_modifier['image_url'];
                    if (file_exists($old_file)) unlink($old_file);
                }
            } else {
                $upload_error = "Impossible de déplacer le fichier vers $destination. Vérifiez les droits d'écriture.";
                error_log($upload_error);
            }
        } else {
            $upload_error = "Extension non autorisée : $ext (autorisées : jpg, jpeg, png, webp, jfif)";
        }
    } elseif (isset($_FILES['image_url']) && $_FILES['image_url']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_error = "Erreur d'upload : code " . $_FILES['image_url']['error'];
    }

    if ($upload_error) {
        echo "<div style='color:red; background:yellow; padding:10px; margin:10px; border-radius:8px;'>$upload_error</div>";
    }

    // Enregistrement en base
    $image_final = $image_final ?? (isset($produit_a_modifier['image_url']) ? $produit_a_modifier['image_url'] : 'default.jpg');
    if (isset($_POST['modifier_produit'])) {
        $sql = "UPDATE produits SET id_categorie=?, nom_produit=?, slug=?, description=?, prix=?, stock=? $image_sql WHERE id=? AND id_artisan=?";
        $params_update = $params;
        if (!empty($image_sql)) $params_update[] = $image_final;
        $params_update[] = $id_produit;
        $params_update[] = $artisan_id;
        $pdo->prepare($sql)->execute($params_update);
    } else {
        $sql = "INSERT INTO produits (id_artisan, id_categorie, nom_produit, slug, description, prix, stock, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        array_unshift($params, $artisan_id);
        $params[] = $image_final;
        $pdo->prepare($sql)->execute($params);
    }
    header("Location: gerer_produits.php?msg=success");
    exit();
}

// RÉCUPÉRATION DES DONNÉES
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$produit_a_modifier = null;
if ($action === 'modifier' && $id_produit) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ? AND id_artisan = ?");
    $stmt->execute([$id_produit, $artisan_id]);
    $produit_a_modifier = $stmt->fetch();
    if (!$produit_a_modifier) header("Location: gerer_produits.php");
}

$stmt_list = $pdo->prepare("SELECT p.*, c.nom as categorie_nom FROM produits p JOIN categories c ON p.id_categorie = c.id WHERE p.id_artisan = ? ORDER BY p.id DESC");
$stmt_list->execute([$artisan_id]);
$all_produits = $stmt_list->fetchAll();

$total_produits = count($all_produits);
$total_stock = array_sum(array_column($all_produits, 'stock'));
$prix_moyen = $total_produits > 0 ? array_sum(array_column($all_produits, 'prix')) / $total_produits : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique - Turath Artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 20px;
        }
        .stat-card {
            border-left: 5px solid #D2691E;
            transition: 0.3s;
            border-radius: 15px;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .product-card {
            border: none;
            border-radius: 20px;
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15);
        }
        .product-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
            background: #f8f9fa;
        }
        .badge-stock {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 30px;
        }
        .btn-soft-outline {
            border: 1px solid #dee2e6;
            background: white;
            border-radius: 40px;
            padding: 8px 18px;
        }
        .toast-notif {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1100;
            min-width: 260px;
        }
    </style>
</head>
<body>

<?php include '../Nav.php'; ?>

<div class="main-content">
    <div class="container-fluid px-4 py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="display-6 fw-bold"><i class="fas fa-store text-warning me-3"></i>Ma Boutique</h1>
                <p class="text-muted mt-1">Gérez vos créations, stock et prix</p>
            </div>
            <a href="gerer_produits.php?action=ajouter" class="btn btn-warning btn-lg rounded-pill shadow-sm">
                <i class="fas fa-plus-circle me-2"></i>Nouveau produit
            </a>
        </div>

        <!-- Statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-card-icon me-3" style="background: rgba(210,105,30,0.1); border-radius: 50%; padding: 12px;">
                            <i class="fas fa-cubes fa-2x" style="color: #D2691E;"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total produits</h6>
                            <h2 class="fw-bold mb-0"><?= $total_produits ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm h-100" style="border-left-color: #28a745;">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-card-icon me-3" style="background: rgba(40,167,69,0.1); border-radius: 50%; padding: 12px;">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Stock total</h6>
                            <h2 class="fw-bold mb-0"><?= $total_stock ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm h-100" style="border-left-color: #17a2b8;">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-card-icon me-3" style="background: rgba(23,162,184,0.1); border-radius: 50%; padding: 12px;">
                            <i class="fas fa-tag fa-2x text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Prix moyen</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($prix_moyen, 0) ?> DH</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des produits -->
        <?php if (empty($all_produits)): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4 class="fw-light">Votre vitrine est vide</h4>
                <p class="text-muted">Ajoutez votre premier produit pour commencer à vendre</p>
                <a href="gerer_produits.php?action=ajouter" class="btn btn-outline-warning rounded-pill mt-2">
                    <i class="fas fa-plus me-1"></i> Ajouter un produit
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($all_produits as $p): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="product-card shadow-sm position-relative">
                        <div class="position-relative">
                            <?php
                                $img_filename = (!empty($p['image_url']) && $p['image_url'] !== 'default.jpg') ? $p['image_url'] : 'default.jpg';
                                $img_src = $web_path . $img_filename;
                                $img_local_path = $upload_dir . $img_filename;
                                if (!file_exists($img_local_path) && $img_filename !== 'default.jpg') {
                                    $img_src = $web_path . 'default.jpg';
                                }
                            ?>
                            <img src="<?= $img_src ?>" class="product-img" alt="<?= htmlspecialchars($p['nom_produit']) ?>">
                            <div class="badge-stock text-white">
                                <i class="fas fa-boxes me-1"></i> Stock: <?= $p['stock'] ?>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge bg-light text-dark mb-2"><?= htmlspecialchars($p['categorie_nom']) ?></span>
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($p['nom_produit']) ?></h5>
                                </div>
                                <h5 class="text-warning fw-bold"><?= number_format($p['prix'], 2) ?> DH</h5>
                            </div>
                            <p class="card-text text-muted small mt-2"><?= htmlspecialchars(mb_substr($p['description'], 0, 80)) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="gerer_produits.php?action=modifier&id=<?= $p['id'] ?>" class="btn btn-sm btn-soft-outline">
                                    <i class="fas fa-edit me-1"></i> Modifier
                                </a>
                                <a href="gerer_produits.php?action=supprimer&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Supprimer définitivement ce produit ?')">
                                    <i class="fas fa-trash-alt"></i>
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

<!-- Modal Ajout/Modification -->
<?php if ($action === 'ajouter' || ($action === 'modifier' && $produit_a_modifier)): ?>
<div class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);" id="productModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-dark text-white border-0 rounded-top-4">
                <h5 class="modal-title">
                    <i class="fas <?= $action === 'ajouter' ? 'fa-plus-circle' : 'fa-edit' ?> me-2"></i>
                    <?= $action === 'ajouter' ? 'Ajouter un produit' : 'Modifier : ' . htmlspecialchars($produit_a_modifier['nom_produit']) ?>
                </h5>
                <a href="gerer_produits.php" class="btn-close btn-close-white"></a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom du produit</label>
                            <input type="text" name="nom_produit" class="form-control rounded-3" value="<?= $produit_a_modifier['nom_produit'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select name="id_categorie" class="form-select rounded-3" required>
                                <?php foreach($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (isset($produit_a_modifier) && $produit_a_modifier['id_categorie'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control rounded-3" rows="3" required><?= $produit_a_modifier['description'] ?? '' ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Prix (DH)</label>
                            <input type="number" step="0.01" name="prix" class="form-control rounded-3" value="<?= $produit_a_modifier['prix'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stock</label>
                            <input type="number" name="stock" class="form-control rounded-3" value="<?= $produit_a_modifier['stock'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Image (JPG, JPEG, PNG, WEBP, JFIF)</label>
                            <?php if ($action === 'modifier' && !empty($produit_a_modifier['image_url']) && $produit_a_modifier['image_url'] !== 'default.jpg'): ?>
                                <div class="mb-2">
                                    <img src="<?= $web_path . $produit_a_modifier['image_url'] ?>" style="height: 60px; border-radius: 8px;" alt="aperçu">
                                    <span class="text-muted ms-2">Image actuelle</span>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image_url" class="form-control rounded-3" accept="image/jpeg,image/png,image/webp,image/jfif">
                            <div class="form-text">Laissez vide pour conserver l'image actuelle.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <a href="gerer_produits.php" class="btn btn-outline-secondary rounded-pill">Annuler</a>
                    <button type="submit" name="<?= $action === 'modifier' ? 'modifier_produit' : 'ajouter_produit' ?>" class="btn btn-warning rounded-pill px-4">
                        <i class="fas fa-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Toast de notification -->
<div class="toast-notif">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-check-circle me-2"></i> Produit enregistré avec succès !</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="fas fa-trash-alt me-2"></i> Produit supprimé.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.onload = function() {
        let toastEl = document.querySelector('.toast');
        if (toastEl) {
            setTimeout(() => toastEl.classList.remove('show'), 4000);
        }
    };
</script>
</body>
</html>