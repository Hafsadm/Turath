<?php
require_once 'connexion.php';
require_once 'vendor/autoload.php'; // Assurez-vous que le chemin est bon : 'vendor/autoload.php'

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$artisan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$artisan_id) {
    header('Location: artisans.php');
    exit();
}

// Récupérer les infos de l'artisan (destinataire)
$stmt = $pdo->prepare("SELECT id, nom, email FROM users WHERE id = ? AND role = 'artisan'");
$stmt->execute([$artisan_id]);
$artisan = $stmt->fetch();
if (!$artisan) die("Artisan introuvable.");

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email_client = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($nom) || empty($email_client) || empty($message)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";
    } else {
        // Configuration SMTP (À MODIFIER AVEC VOS VRAIES INFORMATIONS)
        $mail = new PHPMailer(true);
        try {
            // Paramètres SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';          // Remplacez par votre serveur SMTP
            $mail->SMTPAuth   = true;
            $mail->Username   = 'votre_email_technique@gmail.com';  // ← Votre email SMTP
            $mail->Password   = 'mot_de_passe_application';          // ← Mot de passe d'application (Gmail) ou normal
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // ou 'ssl'
            $mail->Port       = 587;                         // 465 pour SSL, 587 pour TLS

            // Désactiver la vérification SSL (uniquement en développement)
            // $mail->SMTPOptions = array(
            //     'ssl' => array(
            //         'verify_peer' => false,
            //         'verify_peer_name' => false,
            //         'allow_self_signed' => true
            //     )
            // );

            // Destinataires
            $mail->setFrom($mail->Username, 'TURATH');
            $mail->addAddress($artisan['email'], $artisan['nom']); // Destinataire : l'artisan
            $mail->addReplyTo($email_client, $nom);               // Réponse : le client

            // Contenu
            $mail->isHTML(false); // Email en texte brut
            $mail->Subject = "Message de $nom via TURATH (Commande artisan)";
            $mail->Body    = "Nom: $nom\nEmail: $email_client\n\nMessage:\n$message";

            $mail->send();
            $sent = true;
        } catch (Exception $e) {
            $error = "Erreur d'envoi : " . $mail->ErrorInfo;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contacter <?= htmlspecialchars($artisan['nom']) ?> - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4>Contacter <?= htmlspecialchars($artisan['nom']) ?></h4>
                </div>
                <div class="card-body">
                    <?php if ($sent): ?>
                        <div class="alert alert-success">Votre message a été envoyé. L'artisan vous répondra dès que possible.</div>
                        <a href="artisans.php" class="btn btn-secondary">Retour aux artisans</a>
                    <?php else: ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Votre nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Votre email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Message</label>
                                <textarea name="message" rows="5" class="form-control" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning">Envoyer</button>
                            <a href="artisans.php" class="btn btn-secondary">Annuler</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>