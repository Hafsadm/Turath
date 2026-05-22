<?php
require_once 'connexion.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';

if (empty($token)) {
    die("Token manquant.");
}

// Vérifier le token dans la base
$stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expiry > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Lien invalide ou expiré. <a href='forgot_password.php'>Refaire une demande</a>.");
}

$user_id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    if (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expiry = NULL WHERE id = ?");
        $update->execute([$hashed, $user_id]);
        $success = "Votre mot de passe a été modifié avec succès. <a href='login.php'>Connectez-vous maintenant</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Nouveau mot de passe - TURATH</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* mêmes styles que login.php (copie exacte) */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { margin:0; padding:20px; font-family:'Montserrat',sans-serif; background:#3b2a1e; display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .login-card { width:90%; max-width:550px; padding:8% 6%; background:url('assets/images/pap.png') no-repeat center; background-size:contain; text-align:center; color:#3b2a1e; }
        .card-header { margin-bottom:2rem; }
        .card-header i { font-size:clamp(28px,8vw,48px); color:#6b4f3a; margin-bottom:0.5rem; display:inline-block; }
        .card-header h1 { font-family:'Playfair Display',serif; font-size:clamp(28px,8vw,42px); letter-spacing:2px; font-weight:700; margin:0.5rem 0 0; }
        .card-header p { font-family:'Montserrat',sans-serif; font-size:clamp(12px,4vw,16px); letter-spacing:3px; font-weight:500; margin-top:0.25rem; margin-bottom:3rem; }
        .form-group { margin-bottom:1rem; text-align:left; display:flex; flex-direction:column; align-items:center; }
        .form-group label { font-family:'Blackadder ITC',cursive; font-size:clamp(14px,4vw,26px); font-weight:500; color:#4a3222; margin-bottom:0.3rem; width:60%; text-align:left; }
        .form-group input { width:60%; border:none; border-bottom:2px solid #6b4f3a; background:transparent; padding:0.6rem 0.3rem; font-size:clamp(14px,3.5vw,16px); font-family:'Playfair Display',sans-serif; outline:none; }
        .form-group input:focus { border-bottom-color:#8b5a2b; }
        .checkbox-wrapper { display:flex; justify-content:space-between; align-items:center; width:60%; margin:1rem auto 1.5rem; flex-wrap:wrap; gap:0.8rem; font-size:clamp(12px,3vw,14px); }
        .btn-login { background:radial-gradient(circle at 60% 30%, #801c1c, #440101); border:3px solid #000000; color:#f5e6d3; font-family:'Informal Roman',cursive; font-size:clamp(11px,3vw,14px); width:clamp(80px,25vw,90px); height:clamp(80px,25vw,90px); border-radius:50%; cursor:pointer; box-shadow:0 5px 15px rgba(0,0,0,0.4); transition:transform 0.2s, box-shadow 0.2s; display:flex; flex-direction:column; align-items:center; justify-content:center; margin:0.5rem auto 1rem; }
        .btn-login:hover { transform:scale(1.05); box-shadow:0 8px 20px rgba(0,0,0,0.5); }
        .btn-login i { font-size:clamp(20px,6vw,32px); margin-bottom:6px; }
.alert-error, .alert-success {
    padding: 0.8rem;
    margin-bottom: 1.5rem;
    font-size: clamp(12px, 3vw, 14px);
    text-align: left;
    border-radius: 6px;
    width: auto;
    max-width: 47%;
    margin-left: auto;
    margin-right: auto;
    font-family: 'Montserrat', sans-serif;
    word-wrap: break-word;
    overflow-wrap: break-word;
    box-sizing: border-box;
}
        .alert-error { background:rgba(139,0,0,0.12); border-left:4px solid #8b0000; color:#6b1e1e; }
        .alert-success { background:rgba(0,100,0,0.12); border-left:2px solid #2e7d32; color:#1e4a1e; }
        .alert-success a { color:#8b5a2b; text-decoration:underline; }
        .forgot-link { text-decoration:none; color:#5a3e2b; font-family:'Blackadder ITC',cursive; border-bottom:1px dotted transparent; transition:0.2s; }
        .forgot-link:hover { border-bottom-color:#5a3e2b; }
        ::placeholder { font-family:'Georgia',sans-serif; font-style:italic; color:#9b7a5e; opacity:0.8; }
        @media (max-width:480px) { .login-card{ padding:12% 5%; width:95%; } .form-group label, .form-group input, .checkbox-wrapper, .alert-error, .alert-success { width:95%; } .checkbox-wrapper { flex-direction:column; align-items:flex-start; } }
    </style>
</head>
<body>
<div class="login-card">
    <div class="card-header">
        <i class="fas fa-lock"></i>
        <h1>TURATH</h1>
        <p>NOUVEAU MOT DE PASSE</p>
    </div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-feather-alt"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success"><?= $success ?></div>
            <div style="margin-top:1rem;"><a href="login.php" class="forgot-link"><i class="fas fa-arrow-left"></i> Retour à la connexion</a></div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirmer</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-check"></i> Valider
                </button>
            </form>
            <div class="checkbox-wrapper">
                <a href="login.php" class="forgot-link">Retour à la connexion</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>