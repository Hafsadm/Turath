<?php
require_once '../../connexion.php';

// Sécurité : uniquement POST et artisan connecté
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'artisan') {
    header('Location: ../dashboard.php');
    exit();
}

$id_commande = $_POST['commande_id'] ?? null;
$nouveau_statut = $_POST['nouveau_statut'] ?? null;

if (!$id_commande || !$nouveau_statut) {
    header('Location: liste_commandes.php?error=missing_data');
    exit();
}

try {
    $pdo->beginTransaction();

    // 1. Vérifier que cette commande contient bien des produits de cet artisan (optionnel mais sécuritaire)
    $check = $pdo->prepare("
        SELECT COUNT(*) FROM commande_details cd
        JOIN produits p ON cd.produit_id = p.id
        WHERE cd.commande_id = ? AND p.id_artisan = ?
    ");
    $check->execute([$id_commande, $_SESSION['user_id']]);
    if ($check->fetchColumn() == 0) {
        throw new Exception("Vous n'êtes pas autorisé à modifier cette commande.");
    }

    // 2. Mise à jour du statut
    $stmt = $pdo->prepare("UPDATE commande SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveau_statut, $id_commande]);

    // 3. Si livré : marquer le paiement (si mode = 'Paiement à la livraison') et décrémenter le stock
    if ($nouveau_statut === 'livré') {
        // Mettre à jour le statut paiement pour les commandes avec paiement à la livraison
        $paiement = $pdo->prepare("
            UPDATE paiements 
            SET statut_paiement = 'Payé' 
            WHERE commande_id = ? AND mode_paiement = 'Paiement à la livraison'
        ");
        $paiement->execute([$id_commande]);

        // Récupérer les produits (uniquement ceux de l'artisan ? Normalement déduire le stock global)
        // Attention : le stock est global, pas seulement pour l'artisan. Il faut décrémenter le stock total.
        // Mais si plusieurs artisans vendent le même produit ? Non, chaque produit appartient à un seul artisan.
        $details = $pdo->prepare("
            SELECT produit_id, quantite 
            FROM commande_details 
            WHERE commande_id = ?
        ");
        $details->execute([$id_commande]);
        $items = $details->fetchAll();

        foreach ($items as $item) {
            $updateStock = $pdo->prepare("
                UPDATE produits 
                SET stock = stock - ? 
                WHERE id = ? AND stock >= ?
            ");
            $updateStock->execute([$item['quantite'], $item['produit_id'], $item['quantite']]);
        }
    }

    $pdo->commit();

    // Redirection vers la bonne page (sans tiret)
    header("Location: details_commande.php?id=" . $id_commande . "&status=updated");
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // Redirection avec message d'erreur
    header("Location: details_commande.php?id=" . $id_commande . "&error=" . urlencode($e->getMessage()));
    exit();
}
?>
 