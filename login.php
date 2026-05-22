<?php
require_once 'connexion.php';
redirigerSiConnecte();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $error = "Aucun utilisateur trouvé avec cet email.";
        } elseif ($user['status'] != 'actif') {
            $error = "Compte inactif. Veuillez contacter l'administrateur.";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Mot de passe incorrect.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            if ($user['role'] === 'artisan') {
                header('Location: artisan/dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Connexion - TURATH</title>
    <!-- Font Awesome (pour l'icône Hamsa) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Polices vintage -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
   <style>
    /* ----- RESET & BASE ----- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 20px;
    font-family: 'Montserrat', sans-serif;
    background: #3b2a1e; /* fond bois sombre */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* CONTENEUR PRINCIPAL (parchemin) – largeur flexible */
.login-card {
    width: 90%;              /* largeur relative à l'écran */
    max-width: 550px;        /* limite pour les très grands écrans */
    padding: 8% 6%;          /* padding en pourcentage, fluide */
    background: url('assets/images/pap.png') no-repeat center;
    background-size: contain; /* l'image garde ses proportions */
    text-align: center;
    color: #3b2a1e;
}

/* TITRE + ICÔNE HAMSA */
.card-header {
    margin-bottom: 2rem;
}

.card-header i {
    font-size: clamp(28px, 8vw, 48px); /* responsive : entre 28 et 48px */
    color: #6b4f3a;
    margin-bottom: 0.5rem;
    display: inline-block;
}

.card-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(28px, 8vw, 42px);
    letter-spacing: 2px;
    font-weight: 700;
    margin: 0.5rem 0 0;
}

.card-header p {
    font-family: 'Montserrat', sans-serif;
    font-size: clamp(12px, 4vw, 16px);
    letter-spacing: 3px;
    font-weight: 500;
    margin-top: 0.25rem;
    margin-bottom:3rem;

}

/* GROUPES DE CHAMPS – centrage automatique */
.form-group {
    margin-bottom: 1rem;
    text-align: left;
    display: flex;
    flex-direction: column;
    align-items: center;  /* centre tout le contenu */
}

.form-group label {
     font-family: 'Blackadder ITC', cursive;
    font-size: clamp(14px, 4vw, 26px);
    font-weight: 500;
    color: #4a3222;
    margin-bottom: 0.3rem;
    width: 60%;            /* largeur relative */
    text-align: left;
}

.form-group input {
    width: 50%;            /* identique à label pour alignement */
    border: none;
    border-bottom: 2px solid #6b4f3a;
    background: transparent;
    padding: 0.6rem 0.3rem;
    font-size: clamp(14px, 3.5vw, 16px);
    font-family: 'Playfair Display', sans-serif;
    outline: none;
    transition: border-color 0.2s;
}

.form-group input:focus {
    border-bottom-color: #8b5a2b;
}

/* CHECKBOX + LIEN MOT DE PASSE – toujours centrés */
.checkbox-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 60%;            /* même largeur que les champs */
    margin: 1rem auto 1.5rem;
    flex-wrap: wrap;
    gap: 0.8rem;
    font-size: clamp(12px, 3vw, 14px);
}

.checkbox-label {
    font-family: 'Georgia', serif;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.forgot-link {
    text-decoration: none;
    color: #5a3e2b;
    font-family: 'Blackadder ITC', cursive;
    border-bottom: 1px dotted transparent;
    transition: 0.2s;
}

.forgot-link:hover {
    border-bottom-color: #5a3e2b;
}

/* BOUTON ROND – centré automatiquement */
.btn-login {
    background: radial-gradient(circle at 60% 30%, #801c1c, #440101);
    border: 3px solid #000000;
    color: #f5e6d3;
    font-family: 'Informal Roman', cursive;
    

    font-size: clamp(11px, 3vw, 14px);
    width: clamp(80px, 25vw, 90px);
    height: clamp(80px, 25vw, 90px);
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: transform 0.2s ease, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin: 0.5rem auto 1rem;
}

.btn-login:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

.btn-login i {
    font-size: clamp(20px, 6vw, 32px);
    margin-bottom: 6px;
}

/* MESSAGE D'ERREUR */
.alert-error {
    background: rgba(139, 0, 0, 0.12);
    border-left: 4px solid #8b0000;
    padding: 0.8rem;
    margin-bottom: 1.5rem;
    font-size: clamp(12px, 3vw, 14px);
    color: #6b1e1e;
    text-align: left;
    font-family: 'Montserrat', sans-serif;
    border-radius: 6px;
    width: 80%;
    margin-left: auto;
    margin-right: auto;
}

/* Placeholder vintage */
::placeholder {
    font-family: 'Georgia', sans-serif;
    font-style: italic;
    color: #9b7a5e;
    opacity: 0.8;
}

/* ===== AJUSTEMENTS POUR TRÈS PETITS ÉCRANS (<= 480px) ===== */
@media (max-width: 480px) {
    .login-card {
        padding: 12% 5%;
        width: 95%;
    }

    .form-group label,
    .form-group input,
    .checkbox-wrapper,
    .alert-error {
        width: 95%;         /* utilise presque toute la largeur disponible */
    }

    .checkbox-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }
}
   </style>
</head>
<body>
<div class="login-card">
    <div class="card-header">
        <h1>TURATH</h1>
        <p>CONNEXION</p>
    </div>
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <i class="fas fa-feather-alt"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" required autofocus placeholder="votre@email.com">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>

            <div class="checkbox-wrapper">
               
                <a href="forgot_password.php" class="forgot-link">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-login">
                 Se connecter
            </button>
        </form>
    </div>
</div>
</body>
</html>