<?php
session_start();

// 1. On vide toutes les variables de session
$_SESSION = array();

// 2. On détruit la session côté serveur
session_destroy();

// 3. REDIRECTION : ../ signifie "sortir du dossier actuel (artisan)" 
// pour revenir à la racine du projet où se trouve Accueil.php
header('Location: ../index.php');
exit();
?>