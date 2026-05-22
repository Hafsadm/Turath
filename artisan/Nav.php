<?php
// artisan/Nav.php - Sidebar réutilisable
?>
<nav class="sidebar p-4 text-light">
    <div class="mb-5 text-center">
        <h4 class="fw-bold text-warning mb-0">TURATH</h4>
        <small class="text-muted">ESPACE ARTISAN</small>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="/artisan/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-line me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="/artisan/commandes/liste_commandes.php" class="nav-link <?= str_contains($_SERVER['PHP_SELF'], 'commandes') ? 'active' : '' ?>">
                <i class="fas fa-shopping-bag me-2"></i> Mes commandes
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="/artisan/produits/gerer_produits.php" class="nav-link <?= str_contains($_SERVER['PHP_SELF'], 'produits') ? 'active' : '' ?>">
                <i class="fas fa-box-open me-2"></i> Mes produits
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="/artisan/blog/articles.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'ajouter-article.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-book-open"></i> Mes blogs
            </a>
        </li>

          <li class="nav-item mb-2">
            <a href="/artisan/livraisons/liste.php" class="nav-link <?= str_contains($_SERVER['PHP_SELF'], 'livraisons') ? 'active' : '' ?>">
                <i class="fas fa-truck me-2"></i> Livraisons
            </a>
        </li>
        <!-- Nouvelle section Messages -->
        <li class="nav-item mb-2">
            <a href="/artisan/messages/boite-reception.php" class="nav-link <?= str_contains($_SERVER['PHP_SELF'], 'messages') ? 'active' : '' ?>">
                <i class="fas fa-envelope me-2"></i> Messages
            </a>
        </li>

        <li class="nav-item mt-5">
            <a href="logout.php" class="nav-link text-warning">
                <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
            </a>
        </li>
    </ul>
</nav>