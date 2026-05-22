<!-- footer.php - Footer créatif et moderne pour TURATH -->
<head>
      <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<footer class="footer-modern">
 
    
    <div class="container">
        <div class="row g-4">
            <!-- Colonne 1: Logo et description -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <h2 class="footer-logo">TURATH</h2>
                    <div class="logo-divider"></div>
                    <p class="footer-description">
                        Préserver l'authenticité de l'artisanat marocain à travers une plateforme dédiée aux artisans traditionnels.
                    </p>
                    <div class="social-icons mt-4">
                        <a href="#" class="social-icon" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Pinterest">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                     
                    </div>
                </div>
            </div>
            
            <!-- Colonne 2: Navigation rapide -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-section">
                    <h6 class="footer-title">Navigation</h6>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                        <li><a href="Produits.php"><i class="fas fa-chevron-right"></i> Boutique</a></li>
                        <li><a href="artisans.php"><i class="fas fa-chevron-right"></i> Nos Artisans</a></li>
                        <li><a href="blog.php"><i class="fas fa-chevron-right"></i> Récits & Blog</a></li>
                        <!-- <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li> -->
                    </ul>
                </div>
            </div>
            
            <!-- Colonne 3: Informations légales -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-section">
                    <h6 class="footer-title">Légal</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Confidentialité</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Conditions d'utilisation</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Politique de retour</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Livraison</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Colonne 4: Contact et newsletter -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-section">
                    <h6 class="footer-title">Restons connectés</h6>
                    <div class="contact-info">
                        <p>
                            <i class="fas fa-map-marker-alt"></i> 
                            <span>Taroudant, Maroc</span>
                        </p>
                        <p>
                            <i class="fas fa-phone-alt"></i> 
                            <span>+212 5 24 00 09 77</span>
                        </p>
                        <p>
                            <i class="fas fa-envelope"></i> 
                            <span>info@turath.ma</span>
                        </p>
                        <p>
                            <i class="fas fa-clock"></i> 
                            <span>Lun-Ven: 9h - 18h</span>
                        </p>
                    </div>
                    
                    <!-- Newsletter -->
                    <div class="newsletter mt-4">
                        <h6 class="mb-2" style="font-size: 0.9rem;">Newsletter</h6>
                        <div class="input-group">
                            <input type="email" class="form-control newsletter-input" placeholder="Votre email">
                            <button class="btn newsletter-btn" type="button">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <small class="text">Recevez nos actualités et offres exclusives</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Séparateur décoratif -->
        <div class="footer-separator">
            <div class="separator-line"></div>
            <div class="separator-icon">
                <i class="fas fa-hamsa"></i>
            </div>
            <div class="separator-line"></div>
        </div>
        
        <!-- Copyright -->
        <div class="copyright">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">
                        &copy; 2026 TURATH - Patrimoine Artisanal Marocain. 
                        <span class="d-none d-md-inline">Tous droits réservés.</span>
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-paypal"></i>
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Styles CSS du footer -->
<style>
    .footer-modern {
        background: linear-gradient(135deg, #382821 0%, #2c1810 50%, #1a0f0a 100%);
        color: #553e21;
        position: relative;
        margin-top: 0;
        padding-top: 60;
    }
    
    /* Motif décoratif en haut du footer */
    .pattern-divider {
        position: absolute;
        top: -60px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .pattern-divider svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 60px;
        color: #2c1810;
    }
    
    /* Logo et marque */
    .footer-brand {
        position: relative;
    }
    
    .footer-logo {
        font-family: Georgia, 'Times New Roman', Times, serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #dd8545, #b36e5475);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 15px;
        letter-spacing: 2px;
    }
    
    .logo-divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #D2691E, #FFA07A);
        margin: 15px 0 20px 0;
        border-radius: 3px;
    }
    
    .footer-description {
        color: #d4c5b0;
        line-height: 1.6;
        font-size: 0.9rem;
        margin-bottom: 20px;
    }
    
    /* Icônes sociales */
    .social-icons {
        display: flex;
        gap: 15px;
    }
    
    .social-icon {
        width: 40px;
        height: 40px;
        background: rgba(210, 105, 30, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D2691E;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid rgba(210, 105, 30, 0.3);
    }
    
    .social-icon:hover {
        background: #D2691E;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(210, 105, 30, 0.3);
    }
    
    /* Sections du footer */
    .footer-section {
        margin-bottom: 1px;
    }
    
    .footer-title {
        font-size: 1.1rem;
        font-weight: 500;
        margin-bottom: 20px;
        position: relative;
        display: inline-block;
        color: #FFA07A;
    }
    
    .footer-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 2px;
        background: #D2691E;
        border-radius: 2px;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 12px;
    }
    
    .footer-links a {
        color: #d4c5b0;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-links a i {
        font-size: 0.7rem;
        transition: transform 0.3s ease;
    }
    
    .footer-links a:hover {
        color: #D2691E;
        transform: translateX(5px);
    }
    
    .footer-links a:hover i {
        transform: translateX(3px);
    }
    
    /* Contact info */
    .contact-info p {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.9rem;
        color: #d4c5b0;
    }
    
    .contact-info i {
        width: 25px;
        color: #D2691E;
        font-size: 1rem;
    }
    
    /* Newsletter */
    .newsletter-input {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(210, 105, 30, 0.3);
        border-right: none;
        color: #f5e6d3;
        padding: 10px 15px;
    }
    
    .newsletter-input:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: #D2691E;
        box-shadow: none;
        color: #f5e6d3;
    }
    
    .newsletter-input::placeholder {
        color: #8a7a6a;
    }
    
    .newsletter-btn {
        background: #D2691E;
        border: 1px solid #D2691E;
        color: white;
        transition: all 0.3s ease;
    }
    
    .newsletter-btn:hover {
        background: #8B4513;
        transform: translateX(3px);
    }
    
    /* Séparateur décoratif */
    .footer-separator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin: 30px 0 30px;
    }
    
    .separator-line {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(210, 105, 30, 0.5), transparent);
    }
    
    .separator-icon {
        color: #D2691E;
        font-size: 1.5rem;
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
    }
    
    /* Copyright */
    .copyright {
        padding: 20px 0 30px;
        border-top: 1px solid rgba(210, 105, 30, 0.2);
        font-size: 0.85rem;
        color: #8a7a6a;
    }
    
    .payment-methods {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        font-size: 1.5rem;
    }
    
    .payment-methods i {
        opacity: 0.7;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }
    
    .payment-methods i:hover {
        opacity: 1;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .footer-modern {
            padding-top: 40px;
        }
        
        .pattern-divider {
            top: -40px;
        }
        
        .pattern-divider svg {
            height: 40px;
        }
        
        .footer-logo {
            font-size: 2rem;
        }
        
        .payment-methods {
            justify-content: center;
            margin-top: 15px;
        }
        
        .footer-title::after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        .footer-title {
            display: block;
            text-align: center;
        }
        
        .footer-links {
            text-align: center;
        }
        
        .footer-links a {
            justify-content: center;
        }
        
        .contact-info p {
            justify-content: center;
        }
        
        .social-icons {
            justify-content: center;
        }
        
        .logo-divider {
            margin: 15px auto 20px;
        }
        
        .footer-description {
            text-align: center;
        }
    }
    
    /* Animation au scroll */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .footer-modern {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<!-- Script pour la newsletter (optionnel) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterBtn = document.querySelector('.newsletter-btn');
        const newsletterInput = document.querySelector('.newsletter-input');
        
        if (newsletterBtn) {
            newsletterBtn.addEventListener('click', function() {
                const email = newsletterInput.value;
                if (email && email.includes('@')) {
                    alert('Merci pour votre inscription à notre newsletter !');
                    newsletterInput.value = '';
                } else {
                    alert('Veuillez entrer un email valide.');
                }
            });
        }
    });
</script>