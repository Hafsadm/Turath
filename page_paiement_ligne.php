<?php
require_once 'connexion.php';

// Sécurité : Vérifier si on arrive bien du processus de commande
if (!isset($_SESSION['pending_commande_id']) || !isset($_SESSION['pending_amount'])) {
    header('Location: index.php');
    exit();
}

$montant = $_SESSION['pending_amount'];
$num_commande = $_SESSION['pending_num_commande'];
$erreur = $_SESSION['paiement_error'] ?? null;
unset($_SESSION['paiement_error']); // Efface l'erreur après affichage
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Sécurisé - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .payment-card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .bank-header { background: #1a1a1a; color: white; border-radius: 20px 20px 0 0; padding: 20px; }
        .btn-pay { background: #D2691E; color: white; font-weight: bold; border: none; transition: 0.3s; }
        .btn-pay:hover { background: #5f391e; transform: translateY(-2px); }
        .card-logos img { height: 30px; margin-right: 10px; filter: grayscale(100%); opacity: 0.7; }
        .security-badge { font-size: 0.85rem; color: #6c757d; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <h2 style="color: #5f391e; font-weight: bold; font-family: 'Georgia', serif;">TURATH</h2>
                <p class="text-muted small">Passerelle de Paiement Sécurisée</p>
            </div>

            <?php if ($erreur): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <div class="card payment-card">
                <div class="bank-header text-center">
                    <h5 class="mb-1">Finaliser le règlement</h5>
                    <div class="fs-3 fw-bold"><?= number_format($montant, 2) ?> DH</div>
                    <small class="opacity-75">Commande n° <?= htmlspecialchars($num_commande) ?></small>
                </div>

                <div class="card-body p-4">
                    <div class="card-logos text-center mb-4">
                        <i class="fab fa-cc-visa fa-2x mx-2" style="color: #1a1f71;"></i>
                        <i class="fab fa-cc-mastercard fa-2x mx-2" style="color: #eb001b;"></i>
                        <i class="fas fa-credit-card fa-2x mx-2" style="color: #0070ba;"></i>
                    </div>

                    <form action="valider_paiement_ligne.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">NOM DU TITULAIRE</label>
                            <input type="text" class="form-control form-control-lg" placeholder="Nom Prénom" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">NUMÉRO DE CARTE</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-lock"></i></span>
                                <input type="text" class="form-control form-control-lg" placeholder="**** **** **** ****" maxlength="16" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-7 mb-3">
                                <label class="form-label small fw-bold">EXPIRATION (MM/AA)</label>
                                <input type="text" class="form-control form-control-lg" placeholder="12/28" maxlength="5" required>
                            </div>
                            <div class="col-5 mb-3">
                                <label class="form-label small fw-bold">CVV</label>
                                <input type="password" class="form-control form-control-lg" placeholder="123" maxlength="3" required>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <p class="security-badge">
                                <i class="fas fa-shield-alt text-success me-1"></i> 
                                Vos données sont cryptées par protocole SSL 256 bits
                            </p>
                            <button type="submit" class="btn btn-pay w-100 py-3 mb-3">
                                PAYER MAINTENANT
                            </button>
                            <a href="checkout.php" class="text-decoration-none small text-muted">Annuler et retourner au site</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <img src="https://www.cmi.co.ma/sites/default/files/logo_cmi_0.png" alt="CMI Logo" style="height: 40px; opacity: 0.6;">
            </div>
        </div>
    </div>
</div>

</body>
</html>