<?php
require_once '../../connexion.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../../login.php');
    exit();
}
$id_commande = $_GET['id'] ?? 0;
if (!$id_commande) header('Location: liste.php');

// Vérifier autorisation
$check = $pdo->prepare("
    SELECT c.id FROM commande c
    JOIN commande_details cd ON c.id = cd.commande_id
    JOIN produits p ON cd.produit_id = p.id
    WHERE c.id = ? AND p.id_artisan = ? LIMIT 1
");
$check->execute([$id_commande, $_SESSION['user_id']]);
if (!$check->fetch()) die("Commande non autorisée.");

// Récupérer les infos de livraison existantes
$stmt = $pdo->prepare("SELECT * FROM livraisons WHERE commande_id = ?");
$stmt->execute([$id_commande]);
$livraison = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_suivi = $_POST['numero_suivi'];
    $transporteur = $_POST['transporteur'];   // on va le mettre dans statut_livraison
    $date_expedition = $_POST['date_expedition'] ? date('Y-m-d H:i:s', strtotime($_POST['date_expedition'])) : date('Y-m-d H:i:s');
    $date_livraison_estimee = !empty($_POST['date_livraison_estimee']) ? date('Y-m-d H:i:s', strtotime($_POST['date_livraison_estimee'])) : null;

    if ($livraison) {
        $update = $pdo->prepare("UPDATE livraisons SET numero_suivi=?, statut_livraison=?, date_expedition=?, date_livraison_estimee=? WHERE commande_id=?");
        $update->execute([$numero_suivi, $transporteur, $date_expedition, $date_livraison_estimee, $id_commande]);
    } else {
        $insert = $pdo->prepare("INSERT INTO livraisons (commande_id, numero_suivi, statut_livraison, date_expedition, date_livraison_estimee) VALUES (?,?,?,?,?)");
        $insert->execute([$id_commande, $numero_suivi, $transporteur, $date_expedition, $date_livraison_estimee]);
    }
    // Option : changer le statut de la commande en "expédié"
    $pdo->prepare("UPDATE commande SET statut='expédié' WHERE id=?")->execute([$id_commande]);
    header("Location: liste.php?msg=updated");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mise à jour livraison</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <div class="container py-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h3><i class="fas fa-shipping-fast me-2 text-warning"></i>Informations d'expédition</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Numéro de suivi</label>
                            <input type="text" name="numero_suivi" class="form-control" value="<?= htmlspecialchars($livraison['numero_suivi'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label>Transporteur</label>
                            <select name="transporteur" class="form-select">
                                <option value="Colissimo" <?= ($livraison['statut_livraison']??'')=='Colissimo'?'selected':'' ?>>Colissimo</option>
                                <option value="Mondial Relay" <?= ($livraison['statut_livraison']??'')=='Mondial Relay'?'selected':'' ?>>Mondial Relay</option>
                                <option value="DPD" <?= ($livraison['statut_livraison']??'')=='DPD'?'selected':'' ?>>DPD</option>
                                <option value="Chronopost" <?= ($livraison['statut_livraison']??'')=='Chronopost'?'selected':'' ?>>Chronopost</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Date d'expédition</label>
                            <input type="datetime-local" name="date_expedition" class="form-control" value="<?= isset($livraison['date_expedition']) ? date('Y-m-d\TH:i', strtotime($livraison['date_expedition'])) : date('Y-m-d\TH:i') ?>">
                        </div>
                        <div class="mb-3">
                            <label>Date de livraison estimée (optionnel)</label>
                            <input type="datetime-local" name="date_livraison_estimee" class="form-control" value="<?= isset($livraison['date_livraison_estimee']) ? date('Y-m-d\TH:i', strtotime($livraison['date_livraison_estimee'])) : '' ?>">
                        </div>
                        <button type="submit" class="btn btn-warning rounded-pill px-4">Enregistrer</button>
                        <a href="liste.php" class="btn btn-outline-secondary rounded-pill">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>