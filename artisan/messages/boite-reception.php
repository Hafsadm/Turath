<?php
require_once '../../connexion.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../../login.php');
    exit();
}
$artisan_id = $_SESSION['user_id'];

// Récupérer toutes les commandes de l'artisan (pour la liste de conversations)
$stmt = $pdo->prepare("
    SELECT DISTINCT c.id as commande_id, c.numero_commande, u.nom as client_nom,
           (SELECT contenu FROM messages WHERE commande_id = c.id ORDER BY date_envoi DESC LIMIT 1) as dernier_message
    FROM commande c
    JOIN users u ON c.user_id = u.id
    JOIN commande_details cd ON c.id = cd.commande_id
    JOIN produits p ON cd.produit_id = p.id
    WHERE p.id_artisan = ?
    ORDER BY (SELECT date_envoi FROM messages WHERE commande_id = c.id ORDER BY date_envoi DESC LIMIT 1) DESC
");
$stmt->execute([$artisan_id]);
$conversations = $stmt->fetchAll();

// Envoi d'un message (réponse)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commande_id'], $_POST['message'])) {
    $commande_id = $_POST['commande_id'];
    $message = trim($_POST['message']);
    // Récupérer l'id du client pour cette commande
    $client = $pdo->prepare("SELECT user_id FROM commande WHERE id = ?");
    $client->execute([$commande_id]);
    $client_id = $client->fetchColumn();
    if ($client_id && $message) {
        $insert = $pdo->prepare("
            INSERT INTO messages (commande_id, expediteur_id, destinateur_id, objet, contenu, lu)
            VALUES (?, ?, ?, 'Réponse artisan', ?, 0)
        ");
        $insert->execute([$commande_id, $artisan_id, $client_id, $message]);
        header("Location: boite-reception.php?conversation=$commande_id&sent=1");
        exit();
    }
}

// Affichage d'une conversation spécifique
$conv_id = isset($_GET['conversation']) ? (int)$_GET['conversation'] : null;
$messages = [];
if ($conv_id) {
    // Vérifier que cette commande appartient bien à l'artisan
    $check = $pdo->prepare("
        SELECT c.id FROM commande c
        JOIN commande_details cd ON c.id = cd.commande_id
        JOIN produits p ON cd.produit_id = p.id
        WHERE c.id = ? AND p.id_artisan = ? LIMIT 1
    ");
    $check->execute([$conv_id, $artisan_id]);
    if ($check->fetch()) {
        $msgStmt = $pdo->prepare("
            SELECT m.*, u.nom as expediteur_nom 
            FROM messages m
            JOIN users u ON m.expediteur_id = u.id
            WHERE m.commande_id = ? 
            ORDER BY m.date_envoi ASC
        ");
        $msgStmt->execute([$conv_id]);
        $messages = $msgStmt->fetchAll();
        // Marquer les messages reçus comme lus
        $pdo->prepare("UPDATE messages SET lu = 1 WHERE commande_id = ? AND destinateur_id = ?")->execute([$conv_id, $artisan_id]);
    } else {
        $conv_id = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messagerie artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="d-flex">
    <?php require_once '../Nav.php'; ?>
    <div class="main-content">
        <div class="container-fluid px-4 py-4">
            <h1 class="h2 fw-bold"><i class="fas fa-envelope me-2 text-warning"></i>Messages clients</h1>
            <div class="row">
                <div class="col-md-4">
                    <div class="list-group shadow-sm rounded-4 overflow-hidden">
                        <?php foreach ($conversations as $conv): ?>
                        <a href="?conversation=<?= $conv['commande_id'] ?>" class="list-group-item list-group-item-action <?= ($conv_id == $conv['commande_id']) ? 'active' : '' ?>">
                            <div class="d-flex justify-content-between">
                                <strong>#<?= $conv['numero_commande'] ?> - <?= htmlspecialchars($conv['client_nom']) ?></strong>
                            </div>
                            <small class="text-muted"><?= htmlspecialchars(mb_substr($conv['dernier_message'] ?? '', 0, 50)) ?></small>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-8">
                    <?php if ($conv_id): ?>
                    <div class="card shadow-sm rounded-4">
                        <div class="card-header bg-white fw-bold">Conversation commande #<?= $conv_id ?></div>
                        <div class="card-body" style="height: 400px; overflow-y: auto;">
                            
                            
                            
                            <?php foreach ($messages as $msg):
                                $isArtisan = ($msg['expediteur_id'] == $artisan_id);
                            ?>
                            <div class="mb-3 d-flex <?= $isArtisan ? 'justify-content-end' : 'justify-content-start' ?>">
                                <div class="p-3 rounded-3 <?= $isArtisan ? 'bg-warning text-dark' : 'bg-light' ?>" style="max-width: 70%;">
                                    <strong><?= $isArtisan ? 'Moi (Artisan)' : htmlspecialchars($msg['expediteur_nom']) ?></strong><br>
                                    <?= nl2br(htmlspecialchars($msg['contenu'])) ?>
                                    <div class="small text-muted mt-1"><?= date('d/m H:i', strtotime($msg['date_envoi'])) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <form method="POST">
                                <input type="hidden" name="commande_id" value="<?= $conv_id ?>">
                                <div class="input-group">
                                    <textarea name="message" class="form-control" rows="2" placeholder="Votre réponse..."></textarea>
                                    <button type="submit" class="btn btn-warning">Envoyer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-light text-center">Sélectionnez une commande pour voir et répondre aux messages.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>