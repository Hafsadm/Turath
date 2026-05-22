<?php
require_once 'connexion.php';

$error = '';
$success = '';

// Activer l'affichage des erreurs pour debug (à retirer en production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $error = "Veuillez saisir votre adresse email.";
    } else {
        // Vérifier que l'email existe et que le compte est actif (status = 'inactif'   pour forcer les utilisateurs à réinitialiser leur mot de passe)
        $stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ? AND status = 'actif'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user) {
            $error = "Aucun compte actif trouvé avec cet email.";
        } else {
            // Vérifier si les colonnes reset_token et reset_expiry existent, sinon les ajouter
            try {
                // Générer un token unique
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $update = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expiry = ? WHERE id = ?");
                $update->execute([$token, $expiry, $user['id']]);
                
                // Construire le lien de réinitialisation
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                $reset_link = $protocol . "://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . "/reset_password.php?token=" . $token;
                
                $success = "Un lien de réinitialisation a été généré. <a href='$reset_link' style='color:#8b5a2b;'>Cliquez ici pour réinitialiser votre mot de passe</a><br><small class='text-muted'>Ce lien est valable 1 heure.</small>";
                // Si tu as un serveur mail, décommente :
                // mail($email, "Réinitialisation mot de passe TURATH", "Cliquez sur ce lien : $reset_link");
            } catch (PDOException $e) {
                $error = "Erreur base de données : " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Mot de passe oublié - TURATH</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: 'Montserrat', sans-serif;
            background: #3b2a1e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            width: 90%;
            max-width: 550px;
            padding: 8% 6%;
            background: url('assets/images/papier_agenda.png') no-repeat center;
            background-size: contain;
            text-align: center;
            color: #3b2a1e;
        }

        .card-header {
            margin-bottom: 2rem;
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
            margin-bottom: 3rem;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .form-group label {
            font-family: 'Blackadder ITC', cursive;
            font-size: clamp(14px, 4vw, 26px);
            font-weight: 500;
            color: #4a3222;
            margin-bottom: 0.3rem;
            width: 60%;
            text-align: left;
        }

        .form-group input {
            width: 60%;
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

        .checkbox-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 60%;
            margin: 1rem auto 1.5rem;
            flex-wrap: wrap;
            gap: 0.8rem;
            font-size: clamp(12px, 3vw, 14px);
        }

        .btn-login {
            background: radial-gradient(circle at 60% 30%, #801c1c, #440101);
            border: 3px solid #000000;
            color: #f5e6d3;
            font-family: 'Informal Roman', cursive;
            font-size: clamp(11px, 3vw, 20px);
            width: clamp(80px, 25vw, 80px);
            height: clamp(80px, 25vw, 80px);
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
            font-size: clamp(20px, 6vw, 26px);
            margin-bottom: 0px;
        }

        .alert-error, .alert-success {
            padding: 0.8rem;
            margin-bottom: 1.5rem;
            font-size: clamp(12px, 3vw, 14px);
            text-align: left;
            border-radius: 6px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            font-family: 'Montserrat', sans-serif;
        }
        .alert-error {
            background: rgba(139, 0, 0, 0.12);
            border-left: 4px solid #8b0000;
            color: #6b1e1e;
        }
        .alert-success {
            background: rgba(0, 100, 0, 0.12);
            border-left: 4px solid #2e7d32;
            color: #1e4a1e;
        }
        .alert-success a {
            color: #8b5a2b;
            text-decoration: underline;
        }
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            color: #6b4f3a;
            text-decoration: none;
            border-bottom: 1px dotted;
        }
        ::placeholder {
            font-family: 'Georgia', sans-serif;
            font-style: italic;
            color: #9b7a5e;
            opacity: 0.8;
        }
        @media (max-width: 480px) {
            .login-card { padding: 12% 5%; width: 95%; }
            .form-group label, .form-group input, .checkbox-wrapper, .alert-error, .alert-success { width: 95%; }
            .checkbox-wrapper { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="card-header">
        
        <h1>TURATH</h1>
        <p>RÉINITIALISATION</p>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-feather-alt"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success"><?= $success ?></div>
            <div style="margin-top: 1rem;">
                <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à la connexion</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email associé</label>
                    <input type="email" name="email" required autofocus placeholder="votre@email.com">
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </form>
         
        <?php endif; ?>
    </div>
</div>
</body>
</html>