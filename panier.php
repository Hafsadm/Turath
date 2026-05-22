<?php
require_once 'connexion.php';

// Initialisation des variables
$produits_panier = [];
$sous_total = 0;
$taxe_taux = 0.20; // 20% TVA

// Récupération des données produits si le panier n'est pas vide
if (!empty($_SESSION['panier'])) {
    $ids = array_keys($_SESSION['panier']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
    // Requête optimisée : on récupère les détails des produits + artisan
    // Utilisation de htmlspecialchars lors de l'affichage pour la sécurité
    $sql = "SELECT p.*, u.nom as nom_artisan 
            FROM produits p 
            JOIN users u ON p.id_artisan = u.id 
            WHERE p.id IN ($placeholders)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);
    $produits_panier = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Turath</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
   <?php include 'nav.php'; ?>

    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4">Mon Panier</h2>

            <?php if (empty($produits_panier)): ?>
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                    <div class="card-body">
                        <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                        <h3>Votre panier est vide</h3>
                        <p class="text-muted">Découvrez nos merveilles artisanales et commencez vos achats.</p>
                        <a href="Produits.php" class="btn btn-primary rounded-pill px-4 mt-2">Voir les produits</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-white border-bottom">
                                        <tr>
                                            <th class="ps-4 py-3 text-uppercase small fw-bold">Produit</th>
                                            <th class="py-3 text-uppercase small fw-bold">Prix</th>
                                            <th class="py-3 text-uppercase small fw-bold">Quantité</th>
                                            <th class="py-3 text-uppercase small fw-bold">Total</th>
                                            <th class="pe-4 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($produits_panier as $p): 
                                            $quantite = $_SESSION['panier'][$p['id']];
                                            $total_ligne = $p['prix'] * $quantite;
                                            $sous_total += $total_ligne;
                                        ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center py-3">
                                                    <img src="assets/uploads/produits/<?= $p['image_url'] ?>" 
                                                         class="rounded-3 me-3" 
                                                         style="width: 70px; height: 70px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($p['nom_produit']) ?></h6>
                                                        <small class="text-muted">Artisan: <?= htmlspecialchars($p['nom_artisan']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-bold"><?= number_format($p['prix'], 2, ',', ' ') ?> DH</td>
                                            <td>
                                                <div class="input-group input-group-sm" style="width: 100px;">
                                                    <a href="modifier_quantite.php?id=<?= $p['id'] ?>&action=diminuer" class="btn btn-outline-secondary border-end-0">-</a>
                                                    <input type="text" class="form-control text-center bg-white border-start-0 border-end-0 px-0" value="<?= $quantite ?>" readonly>
                                                    <a href="modifier_quantite.php?id=<?= $p['id'] ?>&action=ajouter" class="btn btn-outline-secondary border-start-0">+</a>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-primary"><?= number_format($total_ligne, 2, ',', ' ') ?> DH</td>
                                            <td class="pe-4 text-end">
                                                <a href="modifier_quantite.php?id=<?= $p['id'] ?>&action=supprimer" class="text-danger p-2" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <a href="Produits.php" class="btn btn-link text-decoration-none text-muted p-0">
                            <i class="fas fa-arrow-left me-2"></i>Continuer vos achats
                        </a>
                    </div>

                    <?php 
                        $taxes = $sous_total * $taxe_taux;
                        $total_final = $sous_total + $taxes;
                    ?>
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Résumé de la commande</h5>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">Sous-total</span>
                                    <span class="fw-bold"><?= number_format($sous_total, 2, ',', ' ') ?> DH</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">Livraison</span>
                                    <span class="text-success fw-bold">Gratuite</span>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">TVA (20%)</span>
                                    <span><?= number_format($taxes, 2, ',', ' ') ?> DH</span>
                                </div>

                                <hr class="my-4">

                                <div class="d-flex justify-content-between mb-4">
                                    <span class="h5 mb-0 fw-bold">Total</span>
                                    <span class="h4 mb-0 text-primary fw-bold"><?= number_format($total_final, 2, ',', ' ') ?> DH</span>
                                </div>

                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="checkout.php" class="btn btn-primary w-100 fw-bold py-3 rounded-pill shadow-sm">
                                        Passer à la commande <i class="fas fa-chevron-right ms-2"></i>
                                    </a>
                                <?php else: ?>
                                    <div class="alert alert-info border-0 small mb-3">
                                        <i class="fas fa-info-circle me-2"></i> Connectez-vous pour finaliser votre commande Turath.
                                    </div>
                                    <a href="signup.php" class="btn btn-primary w-100 fw-bold py-3 rounded-pill mb-2">
                                        Créer un compte
                                    </a>
                                    <div class="text-center mt-3">
                                        <p class="small mb-0">Déjà client ? <a href="login.php" class="text-primary fw-bold text-decoration-none">Se connecter</a></p>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-4 pt-3 border-top">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-shield-alt text-success me-2"></i>
                                        <span class="small text-muted">Paiement 100% sécurisé</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-truck text-primary me-2"></i>
                                        <span class="small text-muted">Livraison partout au Maroc</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

   <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>