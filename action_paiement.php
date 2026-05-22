<?php
// Vérifie le chemin ici ! Si config.php est au même niveau, enlève les ../
require_once 'connexion.php'; 

session_start();

// Sécurité : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_paiement'])) {
    $commande_id = $_POST['commande_id'];

    try {
        // Mise à jour du statut de paiement
        $stmt = $pdo->prepare("UPDATE paiements SET statut_paiement = 'Payé' WHERE commande_id = ?");
        $stmt->execute([$commande_id]);

        // Redirection vers la page précédente (les détails de la commande)
        // On suppose que details_commande.php est dans un sous-dossier artisan/commandes/
        header("Location: artisan/commandes/details_commande.php?id=" . $commande_id . "&status=updated");
        exit();
        
    } catch (Exception $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
} else {
    // Si on accède au fichier sans passer par le formulaire
    header('Location: index.php');
    exit();
}