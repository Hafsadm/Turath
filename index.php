<?php
require_once 'connexion.php';

$query_produits = $pdo->prepare("SELECT * FROM produits ORDER BY id DESC LIMIT 3");
$query_produits->execute();
$produits_vedettes = $query_produits->fetchAll();

// 2. Récupérer 3 artisans (en supposant que tu as une table 'utilisateurs' ou 'artisans' avec le rôle 'artisan')
// Ajuste le nom de la table et des colonnes selon ta base de données
$query_artisans = $pdo->prepare("
    SELECT u.*, ad.avatar 
    FROM users u
    LEFT JOIN artisans_details ad ON u.id= ad.user_id
    WHERE u.role = 'artisan' 
    LIMIT 3
");
$query_artisans->execute();

$liste_artisans = $query_artisans->fetchAll();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Turath - Plateforme d'e-commerce dédiée à l'artisanat marocain vintage authentique">
    <meta name="theme-color" content="#B3543D">
    <title>Turath | Patrimoine Artisanal Marocain</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets\style.css">
</head>
<body>
     

<?php include 'nav.php'; ?>  

    <section id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container h-100 d-flex align-items-center position-relative">
            <div class="row">
                <div class="col-lg-8 text-white">
                    <h1 class="display-2 hero-title mb-3">L'Âme de l'Artisanat <br><span class="highlight">Marocain</span></h1>
                    <p class="lead mb-5 op-9">Découvrez une collection exclusive de trésors vintage, préservés et transmis à travers les générations.</p>
                    <div class="hero-buttons">
                        <a href="Produits.php" class="btn btn-outline-light btn-lg">Explorer la Boutique</a>
                        <a href="devenir-artisan.php" class="btn btn-outline-light btn-lg">Devenir Vendeur</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">À propos de Turath</h2>
        <div class="row align-items-center"> <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img-wrapper">
                    <img src="assets\images\Artisanat marocain.png" alt="Artisanat marocain" class="img-fluid rounded shadow-sm">
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="about-content ps-lg-4"> <h3 class="text-terracotta mb-3">Préserver l'Héritage Marocain</h3>
                    <p class="text-muted">Turath est une plateforme d'e-commerce dédiée à la promotion et à la préservation de l'artisanat marocain vintage. Nous connectons les artisans marocains authentiques avec des clients du monde entier qui apprécient la craftsmanship traditionnelle.</p>
                    <p class="text-muted">Chaque produit raconte une histoire - une histoire de culture, de tradition et d'excellence artisanale transmise de génération en génération.</p>
                    
                    <ul class="list-unstyled mt-4">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-gold me-2"></i> <strong>Authenticité garantie</strong> - Produits directs des artisans
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-gold me-2"></i>
                            <strong>Qualité premium</strong> - Artisanat traditionnel
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-gold me-2"></i>
                            <strong>Impact social</strong> - Soutien aux communautés locales
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Featured Products -->
    <!-- Featured Products -->
<section id="featured" class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Produits Vedettes</h2>
        <div class="row g-4">
            <?php if (!empty($produits_vedettes)): ?>
                <?php foreach ($produits_vedettes as $p): ?>
                <div class="col-md-6 col-lg-4"> <!-- Changé à 4 pour un bel affichage de 3 produits -->
                    <div class="product-card h-100 shadow-sm border-0">
                        <div class="product-image" style="height: 250px; overflow: hidden;">
                            <?php 
                                $img_path = "assets/uploads/produits/" . $p['image_url'];
                                $display_img = (!empty($p['image_url']) && file_exists($img_path)) ? $img_path : "assets/images/default-product.jpg";
                            ?>
                            <img src="<?= $display_img ?>" class="img-fluid w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($p['nom_produit']) ?>">
                        </div>
                        <div class="product-content p-3">
                            <h5 class="product-name"><?= htmlspecialchars($p['nom_produit']) ?></h5>
                            <p class="product-description text-muted small">
                                <?= substr(htmlspecialchars($p['description']), 0, 80) ?>...
                            </p>
                            <p class="product-price fw-bold text-terracotta"><?= number_format($p['prix'], 2) ?> DH</p>
                            <a href="detail_produit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Voir détails</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Aucun produit disponible pour le moment.</p>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="Produits.php" class="btn btn-primary btn-lg">Voir tous les produits</a>
        </div>
    </div>
</section>
<!-- Artisan Stories -->
<!-- Artisan Stories -->
<section id="artisans" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Histoires d'Artisans</h2>
        <div class="row g-4">
            <?php if (!empty($liste_artisans)): ?>
                <?php foreach ($liste_artisans as $artisan): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="artisan-card text-center p-4 bg-white rounded shadow-sm h-100 border-0">
                        <?php 
                            // On définit le dossier où sont stockés les avatars
                            $folder = "assets/uploads/avatars/";
                            $avatar_file = $artisan['avatar'];
                            
                            // Vérification : La clé existe-t-elle et le fichier est-il présent sur le disque ?
                            if (!empty($avatar_file) && file_exists($folder . $avatar_file)) {
                                $display_photo = $folder . $avatar_file;
                            } else {
                                // Fallback : Utilisation d'un avatar avec les initiales de l'artisan
                                $name_slug = urlencode($artisan['nom'] . ' ' . ($artisan['prenom'] ?? ''));
                                $display_photo = "https://ui-avatars.com/api/?name=$name_slug&background=B3543D&color=fff";
                            }
                        ?>
                        
                        <!-- Image de l'Artisan -->
                        <div class="mb-3 d-flex justify-content-center">
                            <img src="<?= $display_photo ?>" 
                                 alt="<?= htmlspecialchars($artisan['nom']) ?>" 
                                 class="artisan-image rounded-circle shadow-sm" 
                                 style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #f8f9fa;">
                        </div>
                        
                        <h5 class="mt-3 fw-bold"><?= htmlspecialchars($artisan['nom'] . ' ' . ($artisan['prenom'] ?? '')) ?></h5>
                        
                        <p class="text-muted small mb-3">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                            Région: <?= htmlspecialchars($artisan['ville'] ?? 'Maroc') ?>
                        </p>
                        
                        <p class="text-muted px-2" style="font-size: 0.9rem; line-height: 1.6;">
                            <?php 
                                $bio = $artisan['bio'] ?? ''; // On récupère la bio ou une chaîne vide
                                if (!empty($bio)) {
                                    echo htmlspecialchars(substr($bio, 0, 150)) . '...';
                                } else {
                                    echo "Artisan passionné par la préservation du savoir-faire traditionnel marocain et l'excellence du geste.";
                                }
                            ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-muted italic">Nos artisans préparent leurs histoires...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

    <!-- Statistics -->
  <!-- Section Statistiques Créative -->
<section id="stats" class="stats-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="stats-title">TURATH en chiffres</h2>
            <div class="title-decoration">
                <span class="decoration-line"></span>
                <i class="fas fa-hamsa"></i>
                <span class="decoration-line"></span>
            </div>
            <p class="stats-subtitle">Une communauté qui grandit chaque jour</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter" data-target="200">0</span>
                        <span class="plus">+</span>
                    </div>
                    <h3 class="stat-title">Artisans partenaires</h3>
                    <p class="stat-description">Des mains d'exception au service de l'authenticité</p>
                    <div class="stat-hover-effect"></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter" data-target="500">0</span>
                        <span class="plus">+</span>
                    </div>
                    <h3 class="stat-title">Produits authentiques</h3>
                    <p class="stat-description">Pièces uniques, fabriquées avec passion</p>
                    <div class="stat-hover-effect"></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter" data-target="12">0</span>
                        <span class="plus"></span>
                    </div>
                    <h3 class="stat-title">Régions marocaines</h3>
                    <p class="stat-description">De Tanger à Marrakech, tout le Maroc à l'honneur</p>
                    <div class="stat-hover-effect"></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-smile"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter" data-target="15000">0</span>
                        <span class="plus">+</span>
                    </div>
                    <h3 class="stat-title">Clients satisfaits</h3>
                    <p class="stat-description">Une communauté qui nous fait confiance</p>
                    <div class="stat-hover-effect"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Styles CSS pour la section stats -->
<style>
    .stats-section {
        position: relative;
        padding: 80px 0;
        background: linear-gradient(135deg, #0a0604 0%, #1a0f0a 50%, #0a0604 100%);
        overflow: hidden;
    }
    
    /* Motif de fond marocain */
    .stats-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.03"><path fill="%23D2691E" d="M50,0 L61.8,38.2 L100,38.2 L69.1,61.8 L80.9,100 L50,75.4 L19.1,100 L30.9,61.8 L0,38.2 L38.2,38.2 L50,0 Z"/></svg>');
        background-repeat: repeat;
        background-size: 60px;
        pointer-events: none;
    }
    
    /* Animation de fond */
    .stats-section::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(210,105,30,0.05) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
        pointer-events: none;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .section-header {
        position: relative;
        z-index: 1;
    }
    
    .stats-title {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #D2691E, #FFA07A);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }
    
    .title-decoration {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 20px 0;
    }
    
    .decoration-line {
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #D2691E, transparent);
    }
    
    .title-decoration i {
        color: #D2691E;
        font-size: 1.5rem;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .stats-subtitle {
        color: #d4c5b0;
        font-size: 1.1rem;
        opacity: 0.9;
    }
    
    /* Cartes de statistiques */
    .stat-card {
        position: relative;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px 25px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(210, 105, 30, 0.2);
        overflow: hidden;
        z-index: 1;
    }
    
    .stat-card:hover {
        transform: translateY(-10px);
        border-color: rgba(210, 105, 30, 0.5);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }
    
    .stat-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, rgba(210, 105, 30, 0.2), rgba(255, 160, 122, 0.1));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-icon {
        transform: scale(1.1);
        background: linear-gradient(135deg, rgba(210, 105, 30, 0.3), rgba(255, 160, 122, 0.2));
    }
    
    .stat-icon i {
        font-size: 2.5rem;
        color: #D2691E;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-icon i {
        transform: scale(1.1);
        color: #FFA07A;
    }
    
    .stat-number {
        font-size: 3.5rem;
        font-weight: 800;
        color: #FFA07A;
        margin-bottom: 10px;
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 5px;
    }
    
    .counter {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #D2691E, #FFA07A);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .plus {
        font-size: 2rem;
        font-weight: 600;
        color: #D2691E;
    }
    
    .stat-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #f5e6d3;
        margin: 15px 0 10px;
        letter-spacing: 1px;
    }
    
    .stat-description {
        font-size: 0.85rem;
        color: #d4c5b0;
        line-height: 1.5;
        margin: 0;
    }
    
    .stat-hover-effect {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #D2691E, #FFA07A, #D2691E, transparent);
        transform: translateX(-100%);
        transition: transform 0.4s ease;
    }
    
    .stat-card:hover .stat-hover-effect {
        transform: translateX(0);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stats-section {
            padding: 50px 0;
        }
        
        .stats-title {
            font-size: 1.8rem;
        }
        
        .stat-card {
            padding: 30px 20px;
        }
        
        .stat-number, .counter {
            font-size: 2.5rem;
        }
        
        .plus {
            font-size: 1.5rem;
        }
        
        .stat-title {
            font-size: 1rem;
        }
        
        .stat-description {
            font-size: 0.75rem;
        }
        
        .decoration-line {
            width: 40px;
        }
    }
</style>

<!-- JavaScript pour le compteur animé -->
<script>
    // Compteur animé au scroll
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };
        
        const observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const updateCounter = () => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        const current = parseInt(counter.innerText);
                        const increment = target / speed;
                        
                        if (current < target) {
                            counter.innerText = Math.ceil(current + increment);
                            setTimeout(updateCounter, 20);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    
                    updateCounter();
                    observer.unobserve(counter);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    // Démarrer l'animation au chargement de la page
    document.addEventListener('DOMContentLoaded', animateCounters);
</script>

    <!-- Testimonials -->
<!-- Section Témoignages - Version Créative -->
<section id="testimonials" class="testimonials-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">Ils nous font confiance</span>
            <h2 class="section-title">Ce que disent nos clients</h2>
            <div class="title-decoration">
                <span class="decoration-line"></span>
                <i class="fas fa-hamsa"></i>
                <span class="decoration-line"></span>
            </div>
            <p class="section-subtitle">Des expériences authentiques partagées par notre communauté</p>
        </div>
        
        <div class="testimonials-slider">
            <div class="row g-4">
                <!-- Témoignage 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-right"></i>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "Une découverte exceptionnelle ! Les produits sont d'une qualité remarquable et chaque pièce raconte une histoire. 
                            Le service client est à l'écoute et la livraison rapide. Je recommande les yeux fermés."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Sophie Dupont">
                            </div>
                            <div class="author-info">
                                <h4>Sophie Dupont</h4>
                                <p>Paris, France</p>
                            </div>
                        </div>
                        <div class="testimonial-badge">
                            <i class="fas fa-check-circle"></i> Achat vérifié
                        </div>
                    </div>
                </div>
                
                <!-- Témoignage 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card featured">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-right"></i>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "En tant que collectionneur, je cherche toujours l'authenticité. Turath a su me séduire par la qualité de ses produits 
                            et la transparence sur l'origine artisanale. Un véritable trésor marocain !"
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Ahmed Khalil">
                            </div>
                            <div class="author-info">
                                <h4>Ahmed Khalil</h4>
                                <p>Casablanca, Maroc</p>
                            </div>
                        </div>
                        <div class="testimonial-badge">
                            <i class="fas fa-check-circle"></i> Client fidèle
                        </div>
                    </div>
                </div>
                
                <!-- Témoignage 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            <i class="fas fa-quote-right"></i>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            "Je cherchais des cadeaux authentiques pour ma famille. Les artisans de Turath m'ont offert des créations uniques 
                            qui ont émerveillé tout le monde. Une belle manière de soutenir l'artisanat local."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Marie Dupuis">
                            </div>
                            <div class="author-info">
                                <h4>Marie Dupuis</h4>
                                <p>Montréal, Canada</p>
                            </div>
                        </div>
                        <div class="testimonial-badge">
                            <i class="fas fa-check-circle"></i> Achat vérifié
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Indicateurs de confiance -->
        <div class="trust-indicators">
            <div class="trust-item">
                <i class="fas fa-shield-alt"></i>
                <span>Paiement sécurisé</span>
            </div>
            <div class="trust-item">
                <i class="fas fa-truck"></i>
                <span>Livraison mondiale</span>
            </div>
            <div class="trust-item">
                <i class="fas fa-undo-alt"></i>
                <span>Retour gratuit</span>
            </div>
            <div class="trust-item">
                <i class="fas fa-headset"></i>
                <span>Support 24/7</span>
            </div>
        </div>
    </div>
</section>

<style>
    .testimonials-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #ffffff 0%, #fff8f0 100%);
        position: relative;
        overflow: hidden;
    }
    
    .testimonials-section::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background-image: radial-gradient(circle at 10% 20%, rgba(210,105,30,0.03) 2%, transparent 2.5%);
        background-size: 40px 40px;
        pointer-events: none;
    }
    
    .section-badge {
        display: inline-block;
        background: rgba(210, 105, 30, 0.1);
        color: #D2691E;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #2C1810;
        margin-bottom: 20px;
    }
    
    .title-decoration {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 20px 0;
    }
    
    .decoration-line {
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #D2691E, transparent);
    }
    
    .title-decoration i {
        color: #D2691E;
        font-size: 1.5rem;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .section-subtitle {
        color: #6B5B4F;
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .testimonial-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(210, 105, 30, 0.1);
    }
    
    .testimonial-card.featured {
        background: linear-gradient(135deg, #2C1810, #3D2317);
        color: #f5e6d3;
    }
    
    .testimonial-card.featured .testimonial-text {
        color: #f5e6d3;
    }
    
    .testimonial-card.featured .author-info h4 {
        color: #FFA07A;
    }
    
    .testimonial-card.featured .author-info p {
        color: #d4c5b0;
    }
    
    .testimonial-quote {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 4rem;
        color: rgba(210, 105, 30, 0.1);
    }
    
    .testimonial-card.featured .testimonial-quote {
        color: rgba(255, 160, 122, 0.1);
    }
    
    .testimonial-rating {
        margin-bottom: 20px;
        color: #FFB800;
        font-size: 1.1rem;
    }
    
    .testimonial-text {
        color: #4A2A18;
        line-height: 1.6;
        margin-bottom: 25px;
        font-style: italic;
        min-height: 120px;
    }
    
    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .author-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #D2691E;
    }
    
    .author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .author-info h4 {
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 5px;
        color: #2C1810;
    }
    
    .author-info p {
        font-size: 0.85rem;
        color: #8A7A6A;
        margin: 0;
    }
    
    .testimonial-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        color: #D2691E;
        padding: 5px 10px;
        background: rgba(210, 105, 30, 0.1);
        border-radius: 20px;
        width: fit-content;
    }
    
    .trust-indicators {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-top: 60px;
        flex-wrap: wrap;
    }
    
    .trust-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #2C1810;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .trust-item i {
        font-size: 1.2rem;
        color: #D2691E;
    }
    
    @media (max-width: 768px) {
        .testimonials-section {
            padding: 50px 0;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .trust-indicators {
            gap: 20px;
        }
        
        .trust-item {
            font-size: 0.8rem;
        }
    }
</style>

      

      <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>
