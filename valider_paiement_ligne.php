<?php
// 1. S'assurer qu'il n'y a AUCUN espace avant le <?php
require_once 'connexion.php';

if (!isset($_SESSION['pending_commande_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commande_id = $_SESSION['pending_commande_id'];
    $montant = $_SESSION['pending_amount'];
    $num_commande = $_SESSION['pending_num_commande'];
    $transaction_id = 'TURATH-' . strtoupper(bin2hex(random_bytes(4)));

    try {
        $pdo->beginTransaction();

        $stmt_pay = $pdo->prepare("
            INSERT INTO paiements (commande_id, montant, mode_paiement, statut_paiement, transaction_id, date_paiement) 
            VALUES (?, ?, 'Carte Bancaire', 'Payé', ?, NOW())
        ");
        $stmt_pay->execute([$commande_id, $montant, $transaction_id]);

        $stmt_cmd = $pdo->prepare("UPDATE commande SET statut = 'payé' WHERE id = ?");
        $stmt_cmd->execute([$commande_id]);

        $pdo->commit();

        // On garde le numéro de commande en variable locale avant de vider la session
        $id_pour_redirection = $num_commande;

        unset($_SESSION['panier']);
        unset($_SESSION['pending_commande_id']);
        unset($_SESSION['pending_amount']);
        unset($_SESSION['pending_num_commande']);

        // 4. Redirection forcée
       header("Location: confirmation.php?id=" . $id_pour_redirection . "&commande_id=" . $commande_id . "&status=success");
            exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        die("Erreur : " . $e->getMessage());
    }
}