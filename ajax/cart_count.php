<?php
session_start();
$count = 0;
if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    $count = array_sum($_SESSION['panier']); // si panier = [id => quantité]
}
header('Content-Type: application/json');
echo json_encode(['count' => $count]);