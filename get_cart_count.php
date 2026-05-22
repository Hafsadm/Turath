<?php
session_start();

// Exemple : ton panier est un tableau $_SESSION['cart']
// On suppose chaque ligne avec une quantité
$count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'] ?? 1;
    }
}

header('Content-Type: application/json');
echo json_encode(['count' => $count]);
?>