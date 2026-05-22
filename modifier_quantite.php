<?php
require_once 'connexion.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['panier'][$id])) {
        if ($action === 'ajouter') {
            $_SESSION['panier'][$id]++;
        } 
        elseif ($action === 'diminuer') {
            if ($_SESSION['panier'][$id] > 1) {
                $_SESSION['panier'][$id]--;
            } else {
                // Si on descend en dessous de 1, on supprime l'article
                unset($_SESSION['panier'][$id]);
            }
        } 
        elseif ($action === 'supprimer') {
            unset($_SESSION['panier'][$id]);
        }
    }
}

// Retour automatique au panier après l'action
header('Location: panier.php');
exit();