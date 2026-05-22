<?php
require_once 'connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
    header('Location: login.php');
    exit();
}

$commande_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$commande_id) {
    header('Location: mes_commandes.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Vérifier que la commande appartient au client
$stmt = $pdo->prepare("SELECT * FROM commande WHERE id = ? AND user_id = ?");
$stmt->execute([$commande_id, $user_id]);
$commande = $stmt->fetch();
if (!$commande) {
    header('Location: mes_commandes.php');
    exit();
}

// Détails des produits
$stmt = $pdo->prepare("
    SELECT cd.*, p.nom_produit, p.image_url
    FROM commande_details cd
    JOIN produits p ON cd.produit_id = p.id
    WHERE cd.commande_id = ?
");
$stmt->execute([$commande_id]);
$items = $stmt->fetchAll();

// Livraison (corrigé : pas de chaînage)
$stmt = $pdo->prepare("SELECT * FROM livraisons WHERE commande_id = ?");
$stmt->execute([$commande_id]);
$liv = $stmt->fetch();

// Messages
$stmt = $pdo->prepare("
    SELECT m.*, u.nom as expediteur_nom
    FROM messages m
    JOIN users u ON m.expediteur_id = u.id
    WHERE m.commande_id = ?
    ORDER BY m.date_envoi ASC
");
$stmt->execute([$commande_id]);
$conversation = $stmt->fetchAll();

// Envoi message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $contenu = trim($_POST['message']);
    if ($contenu) {
        // Récupérer l'artisan (premier produit de la commande)
        $stmt = $pdo->prepare("
            SELECT p.id_artisan 
            FROM commande_details cd
            JOIN produits p ON cd.produit_id = p.id
            WHERE cd.commande_id = ?
            LIMIT 1
        ");
        $stmt->execute([$commande_id]);
        $artisan_id = $stmt->fetchColumn();
        if ($artisan_id) {
            $insert = $pdo->prepare("
                INSERT INTO messages (commande_id, expediteur_id, destinateur_id, objet, contenu, lu)
                VALUES (?, ?, ?, 'Question du client', ?, 0)
            ");
            $insert->execute([$commande_id, $user_id, $artisan_id, $contenu]);
            header("Location: suivi_commande.php?id=$commande_id&msg=sent");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi commande #<?= htmlspecialchars($commande['numero_commande']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #FFF8F0; }
        .card-detail { border-radius: 20px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
    </style>
</head>
<body>
<?php require_once 'nav.php'; ?>
<div class="container py-5">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'sent'): ?>
        <div class="alert alert-success">Message envoyé à l'artisan.</div>
    <?php endif; ?>

    <div class="card card-detail">
        <div class="card-body p-4">
            <h3 class="fw-bold">Commande #<?= htmlspecialchars($commande['numero_commande']) ?></h3>
            <p class="text-muted">Passée le <?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></p>
            <hr>
            <h5>Articles commandés</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; foreach ($items as $item): $total += $item['prix_unitaire'] * $item['quantite']; ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nom_produit']) ?></td>
                            <td><?= number_format($item['prix_unitaire'], 2) ?> DH</td>
                            <td><?= $item['quantite'] ?></td>
                            <td><?= number_format($item['prix_unitaire'] * $item['quantite'], 2) ?> DH</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end">Total</th><th><?= number_format($total, 2) ?> DH</th></tr>
                    </tfoot>
                </table>
            </div>
            <hr>
            <h5>Statut de la commande</h5>
            <p><span class="badge bg-<?= $commande['statut'] == 'livré' ? 'success' : ($commande['statut'] == 'expédié' ? 'info' : 'warning') ?> text-dark px-3 py-2"><?= ucfirst($commande['statut']) ?></span></p>
            <?php if ($liv && $liv['numero_suivi']): ?>
                <p><strong>Numéro de suivi :</strong> <?= htmlspecialchars($liv['numero_suivi']) ?></p>
                <p><strong>Transporteur :</strong> <?= htmlspecialchars($liv['statut_livraison'] ?? 'Non renseigné') ?></p>
                <p><strong>Expédié le :</strong> <?= date('d/m/Y', strtotime($liv['date_expedition'])) ?></p>
            <?php else: ?>
                <p class="text-muted">Aucune information de livraison pour l'instant.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card card-detail">
        <div class="card-body p-4">
            <h5><i class="fas fa-envelope me-2 text-warning"></i>Contacter l'artisan</h5>
            <div class="border rounded p-3 mb-3" style="max-height: 300px; overflow-y: auto;">
                <?php if (empty($conversation)): ?>
                    <p class="text-muted">Aucun message pour cette commande.</p>
                <?php else: ?>
                    <?php foreach ($conversation as $msg): ?>
                        <div class="mb-2 <?= ($msg['expediteur_id'] == $user_id) ? 'text-end' : '' ?>">
                            <div class="d-inline-block p-2 rounded bg-light" style="max-width: 75%;">
                                <strong><?= htmlspecialchars($msg['expediteur_nom']) ?></strong><br>
                                <?= nl2br(htmlspecialchars($msg['contenu'])) ?>
                                <div class="small text-muted"><?= date('d/m H:i', strtotime($msg['date_envoi'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form method="POST">
                <textarea name="message" class="form-control mb-2" rows="2" placeholder="Votre message (question sur délai, livraison, etc.)" required></textarea>
                <button type="submit" class="btn btn-warning rounded-pill px-4">Envoyer</button>
            </form>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>