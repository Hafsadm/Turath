<?php
require_once 'connexion.php';
redirigerSiConnecte();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $telephone = trim($_POST['telephone'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            // Hasher le mot de passe
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insérer l'utilisateur (avec rôle par défaut et date)
            $stmt = $pdo->prepare("
                INSERT INTO users (nom, prenom, email, password, telephone, ville, role, date_inscription) 
                VALUES (?, ?, ?, ?, ?, ?, 'client', NOW())
            ");
            
            if ($stmt->execute([$nom, $prenom, $email, $hashed_password, $telephone, $ville])) {
                // CONNEXION AUTOMATIQUE
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_nom'] = $nom;
                $_SESSION['user_role'] = 'client';

                $success = "Inscription réussie ! Redirection en cours...";
                
                // Redirection vers checkout si panier plein, sinon accueil
                $redirect_url = !empty($_SESSION['panier']) ? 'checkout.php' : 'index.php';
                header("refresh:2;url=$redirect_url");
            } else {
                $error = "Une erreur est survenue. Veuillez réessayer.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #5f391e;
            --secondary-color: #D2691E;
            --light-bg: #FFF8F0;
        }
        
        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #F5E6D3 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .auth-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 2rem;
            text-align: center;
            color: white;
        }
        
        .auth-body { padding: 2rem; }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 10px 15px;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: none;
        }
        
        .btn-auth {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: 0.3s;
        }
        
        .btn-auth:hover { transform: translateY(-2px); opacity: 0.9; }

        .pattern-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%238B4513" opacity="0.05"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>');
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="pattern-overlay"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="auth-card">
                    <div class="auth-header">
                        <i class="fas fa-hamsa fa-3x mb-3"></i>
                        <h2>Créer un compte</h2>
                        <p>Rejoignez l'univers de l'artisanat marocain</p>
                    </div>
                    <div class="auth-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success mb-4"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="signup.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="prenom" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ville</label>
                                    <select class="form-select" name="ville">
                                        <option value="Casablanca">Casablanca</option>
                                        <option value="Marrakech">Marrakech</option>
                                        <option value="Rabat">Rabat</option>
                                        <option value="Fès">Fès</option>
                                        <option value="Agadir">Agadir</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Confirmation <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-auth">
                                <i class="fas fa-user-plus me-2"></i> S'inscrire sur Turath
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p>Déjà membre ? <a href="login.php" class="text-decoration-none" style="color: var(--secondary-color);">Se connecter</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>