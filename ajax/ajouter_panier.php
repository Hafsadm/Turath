<?php
require_once '../connexion.php';

$response = ['success' => false, 'message' => '', 'count' => 0];

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    // Ajouter ou incrémenter
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }

    $response['success'] = true;
    $response['count'] = array_sum($_SESSION['panier']); // Nombre total d'articles
    $response['message'] = "Produit ajouté !";
}

header('Content-Type: application/json');
echo json_encode($response);





