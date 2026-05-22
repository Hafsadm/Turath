<?php
session_start();
// Connexion à la base de données (à adapter avec tes identifiants)
$host = 'sql201.infinityfree.com';
$dbname = 'if0_41828987_turath_db';
$username = 'if0_41828987';
$password = 'FATTUjVo10b4a';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et sécurisation des données
    $nom_complet = htmlspecialchars($_POST['nom_complet']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hachage sécurisé
    $telephone = htmlspecialchars($_POST['telephone']);
    $ville = htmlspecialchars($_POST['ville']);
    $role = 'artisan';
    $status = 'actif';

    $nom_boutique = htmlspecialchars($_POST['nom_boutique']);
    $specialite = htmlspecialchars($_POST['specialite']);
    $bio = htmlspecialchars($_POST['bio_historique']);

    // 2. Gestion de l'upload de l'Avatar
    $avatar_name = "default_avatar.png"; // Image par défaut
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            // Créer un nom unique pour éviter les doublons (ex: 162534_nom.png)
            $avatar_name = time() . '_' . basename($filename);
            $upload_dir = 'assets/uploads/avatars/';
            
            // Créer le dossier s'il n'existe pas
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_dir . $avatar_name);
        }
    }

    try {
        // Début de la transaction
        $pdo->beginTransaction();

        // 3. Insertion dans la table 'users'
        $sql_user = "INSERT INTO users (nom, email, password, telephone, ville, role, status, date_inscription) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt_user = $pdo->prepare($sql_user);
        $stmt_user->execute([$nom_complet, $email, $password, $telephone, $ville, $role, $status]);

        // Récupérer l'ID de l'utilisateur qui vient d'être créé
        $user_id = $pdo->lastInsertId();

        // 4. Insertion dans la table 'artisan_details'
        $sql_artisan = "INSERT INTO artisans_details (user_id, nom_boutique, bio_historique, avatar, specialite) 
                        VALUES (?, ?, ?, ?, ?)";
        $stmt_artisan = $pdo->prepare($sql_artisan);
        $stmt_artisan->execute([$user_id, $nom_boutique, $bio, $avatar_name, $specialite]);

        // Valider la transaction
        $pdo->commit();

        // Redirection vers une page de succès ou le dashboard
        $_SESSION['success'] = "Compte artisan créé avec succès ! Connectez-vous.";
        header("Location: artisan/dashboard.php");
        exit();

    } catch (Exception $e) {
        // En cas d'erreur, on annule tout ce qui a été fait
        $pdo->rollBack();
        echo "Erreur lors de l'inscription : " . $e->getMessage();
    }
}