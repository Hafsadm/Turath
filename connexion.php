<?php
// config.php - Configuration de la base de données
// config.php
define('BASE_URL', '//' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/');

// On vérifie si une session n'est pas déjà lancée avant de faire session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Paramètres de connexion
define('DB_HOST', 'sql201.infinityfree.com');
define('DB_NAME', 'if0_41828987_turath_db');
define('DB_USER', 'if0_41828987');     // Ton utilisateur MySQL
define('DB_PASS', 'FATTUjVo10b4a');          // Ton mot de passe MySQL

// Connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Fonction pour vérifier si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION['user_id']);
}


// Fonction pour rediriger si non connecté
function redirigerSiNonConnecte() {
    if (!estConnecte()) {
        header('Location: login.php');
        exit();
    }
}

// Fonction pour rediriger si déjà connecté
function redirigerSiConnecte() {
    if (estConnecte()) {
        header('Location: index.php');
        exit();
    }
}

?>