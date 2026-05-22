<?php
require_once 'connexion.php';

// Sécurité : si l'utilisateur n'est pas connecté, il ne peut pas payer
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Sécurité : si le panier est vide, retour à l'accueil
if (empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$total_panier = 0;

// Calcul du total pour l'affichage
foreach ($_SESSION['panier'] as $id_produit => $quantite) {
    // Correction ici : Assure-toi que la colonne est bien 'nom_produit' ou 'designation'
    $stmt = $pdo->prepare("SELECT nom_produit, prix FROM produits WHERE id = ?");
    $stmt->execute([$id_produit]);
    $produit = $stmt->fetch();
    if ($produit) {
        $total_panier += $produit['prix'] * $quantite;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation de commande - TURATH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #5f391e; --secondary-color: #D2691E; }
        body { background-color: #FFF8F0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .checkout-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white; }
        .btn-confirm { background: var(--primary-color); color: white; font-weight: 600; transition: 0.3s; border: none; }
        .btn-confirm:hover { background: var(--secondary-color); transform: translateY(-2px); }
        .payment-option { cursor: pointer; transition: 0.2s; border: 2px solid #eee; }
        .payment-option:hover { border-color: var(--secondary-color); }
        .form-check-input:checked + .form-check-label { font-weight: bold; color: var(--primary-color); }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4 text-center" style="color: var(--primary-color); font-weight: 700;">Finaliser ma commande</h2>
    
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card checkout-card p-2">
                <div class="card-body p-4">
                    <form action="traitement_commande.php" method="POST">
                        <h5 class="mb-4 border-bottom pb-2"><i class="fas fa-map-marker-alt me-2"></i>Informations de livraison</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Téléphone de livraison <span class="text-danger">*</span></label>
                                <input type="tel" name="telephone_livraison" class="form-control" required placeholder="06XXXXXXXX">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ville <span class="text-danger">*</span></label>
                                <select name="ville_livraison" class="form-select" required>
                                    <option value="Casablanca">Casablanca</option>
                                    <option value="Marrakech">Marrakech</option>
                                    <option value="Rabat">Rabat</option>
                                    <option value="Fès">Fès</option>
                                    <option value="Agadir">Agadir</option>
                                    <option value="Taroudant">Taroudant</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Adresse précise <span class="text-danger">*</span></label>
                            <textarea name="adresse_livraison" class="form-control" rows="2" required placeholder="N° de rue, quartier, appartement..."></textarea>
                        </div>

                        <h5 class="mb-4 border-bottom pb-2 mt-4"><i class="fas fa-credit-card me-2"></i>Mode de paiement</h5>
                        
                        <div class="mb-4">
                            <div class="form-check payment-option p-3 rounded mb-2">
                                <input class="form-check-input" type="radio" name="methode_paiement" id="cod" value="livraison" checked>
                                <label class="form-check-label w-100" for="cod">
                                    <i class="fas fa-money-bill-wave me-2 text-success"></i> Paiement à la livraison
                                </label>
                            </div>
                            <div class="form-check payment-option p-3 rounded">
                                <input class="form-check-input" type="radio" name="methode_paiement" id="card" value="carte">
                                <label class="form-check-label w-100" for="card">
                                    <i class="fas fa-credit-card me-2 text-primary"></i> Paiement par Carte Bancaire
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-confirm w-100 py-3 shadow-sm">
                            <i class="fas fa-lock me-2"></i>Valider ma commande (<?= $total_panier ?> DHS)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card checkout-card sticky-top" style="top: 20px;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Résumé des articles</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                            <tbody>
                                <?php 
                                foreach ($_SESSION['panier'] as $id => $qte): 
                                    $stmt = $pdo->prepare("SELECT nom_produit, prix FROM produits WHERE id = ?");
                                    $stmt->execute([$id]);
                                    $p = $stmt->fetch();
                                ?>
                                    <tr>
                                        <td>
                                            <span class="fw-bold"><?= htmlspecialchars($p['nom_produit']) ?></span><br>
                                            <small class="text-muted">Quantité: <?= $qte ?></small>
                                        </td>
                                        <td class="text-end text-nowrap"><?= $p['prix'] * $qte ?> DHS</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Sous-total</span>
                        <span><?= $total_panier ?> DHS</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Frais de livraison</span>
                        <span class="text-success fw-bold">Gratuit</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center fw-bold fs-4 pt-2 border-top">
                        <span>Total</span>
                        <span style="color: var(--secondary-color);"><?= $total_panier ?> DHS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>