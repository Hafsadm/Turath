<?php

require_once 'connexion.php';
// Ce fichier doit être inclus APRÈS avoir démarré la session
// Assure-toi que config.php est inclus avant dans chaque page
?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top custom-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-text" style="font-weight: bold; font-family: 'Playfair Display', serif;">TURATH</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto text-uppercase small fw-bold">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'Produits.php' ? 'active' : ''; ?>" href="Produits.php">
                        Boutique
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'artisans.php' ? 'active' : ''; ?>" href="artisans.php">
                        Nos Artisans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>" href="blog.php">
                        Récits
                    </a>
                </li>
                    

   
                  <li class="nav-item">
                    <a class="nav-link position-relative" href="panier.php">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cartCountBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            0
                        </span>
                    </a>
                </li>

                
                <?php if (!isset($_SESSION['user_id']) || !estConnecte()): ?>
                    <!-- Utilisateur NON connecté -->
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    </li>
                    
                <?php else: ?>
                    <!-- Utilisateur connecté -->
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_prenom'] ?? $_SESSION['user_nom']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="suivi_commande.php">
                                    <i class="fas fa-shopping-bag"></i> Mes commandes
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<script>
// Mettre à jour le badge du panier
function updateCartBadge() {
    fetch('ajax/cart_count.php')  // chemin absolu
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('cartCountBadge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        })
        .catch(error => console.error('Erreur updateCartBadge:', error));
}

// Ajouter au panier via AJAX
function addToCart(productId) {
    fetch('ajax/ajouter_panier.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(productId),
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le badge avec le nouveau nombre
            const badge = document.getElementById('cartCountBadge');
            if (badge) {
                badge.textContent = data.count;
                if (data.count > 0) {
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
            // Option : afficher une notification toast
            console.log(data.message);
        } else {
            console.error('Erreur:', data.message);
        }
    })
    .catch(error => console.error('Erreur réseau:', error));
}

// Attacher les événements après chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge(); // initialisation

    // Délégation d'événement pour les boutons ajoutés dynamiquement
    document.body.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-add-to-cart');
        if (btn) {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            if (productId) addToCart(productId);
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Intercepter tous les liens qui pointent vers ajouter_panier.php
    document.body.addEventListener('click', function(e) {
        let link = e.target.closest('a[href*="ajouter_panier.php"]');
        if (link) {
            e.preventDefault();
            let url = link.href;
            // Extraire l'id du produit (ex: ajouter_panier.php?id=123)
            let match = url.match(/[?&]id=(\d+)/);
            if (match) {
                addToCart(match[1]);
            }
        }
    });
});
</script>
<!-- Styles CSS pour la navigation -->
<style>
    .custom-navbar {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .brand-text {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, #8B4513, #D2691E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .navbar-nav .nav-link {
        color: #4A2A18;
        font-weight: 600;
        transition: color 0.3s ease;
        position: relative;
    }
    
    .navbar-nav .nav-link:hover {
        color: #D2691E;
    }
    
    .navbar-nav .nav-link.active {
        color: #D2691E;
    }
    
    .navbar-nav .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 2px;
        background: #D2691E;
        border-radius: 2px;
    }
    
    .dropdown-menu {
        border: none;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-top: 10px;
    }
    
    .dropdown-item {
        padding: 8px 20px;
        transition: all 0.3s ease;
    }
    
    .dropdown-item:hover {
        background: #FFF8F0;
        color: #D2691E;
        padding-left: 25px;
    }
    
    @media (max-width: 992px) {
        .navbar-nav {
            text-align: center;
            padding: 20px 0;
        }
        
        .nav-item {
            margin: 5px 0;
        }
        
        .navbar-nav .nav-link.active::after {
            display: none;
        }
    }
</style>