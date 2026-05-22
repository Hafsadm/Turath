<?php
require_once 'index.php';

// Récupération du numéro de commande depuis l'URL
$num_commande = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : 'Inconnu';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// On tente de retrouver l'ID numérique de la commande (pour le suivi)
$commande_id = null;
if ($num_commande !== 'Inconnu') {
    $stmt = $pdo->prepare("SELECT id FROM commande WHERE numero_commande = ?");
    $stmt->execute([$num_commande]);
    $row = $stmt->fetch();
    if ($row) {
        $commande_id = $row['id'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande Confirmée - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #FFF8F0; font-family: 'Segoe UI', sans-serif; }
        .success-card {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            padding: 40px;
            margin-top: 50px;
        }
        .check-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .order-number {
            background-color: #f8f9fa;
            border: 2px dashed #D2691E;
            padding: 10px 20px;
            display: inline-block;
            border-radius: 10px;
            color: #5f391e;
            font-weight: bold;
        }
        .btn-home {
            background-color: #5f391e;
            color: white;
            border-radius: 30px;
            padding: 12px 30px;
            transition: 0.3s;
        }
        .btn-home:hover {
            background-color: #D2691E;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="success-card">
                <div class="check-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h1 class="display-5 fw-bold" style="color: #5f391e;">Merci pour votre confiance !</h1>
                <p class="lead text-muted mb-4">
                    Votre commande a été enregistrée avec succès. Nos artisans s'apprêtent à préparer vos trésors.
                </p>

                <div class="mb-4">
                    <p class="mb-1 text-uppercase small fw-bold text-muted">Numéro de commande</p>
                    <div class="order-number fs-4">
                        <?= $num_commande ?>
                    </div>
                </div>

                <div class="alert alert-info border-0 shadow-sm mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <?php if ($status === 'success'): ?>
                        Votre paiement en ligne a été validé. Vous recevrez un e-mail de confirmation sous peu.
                    <?php else: ?>
                        Le paiement se fera à la livraison. Préparez le montant exact pour faciliter la réception.
                    <?php endif; ?>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="Accueil.php" class="btn btn-home shadow-sm">
                        <i class="fas fa-shopping-bag me-2"></i>Continuer mes achats
                    </a>
                    <?php if ($commande_id): ?>
                        <a href="suivi_commande.php?id=<?= $commande_id ?>" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-truck me-2"></i>Suivre ma commande
                        </a>
                    <?php else: ?>
                        <a href="mes_commandes.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-list me-2"></i>Voir mes commandes
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <p class="mt-5 text-muted">
                Une question ? Contactez notre support à <span class="text-dark fw-bold">support@turath.ma</span>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>