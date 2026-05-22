<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Détails du produit - Turath">
    <title>Détails du produit - Turath</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
   <?php include 'nav.php'; ?>

    <!-- Breadcrumb -->
    <section class="py-3 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="products.html">Produits</a></li>
                    <li class="breadcrumb-item active">Détails du produit</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Product Details -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Product Image -->
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=600&h=600&fit=crop" alt="Tapis Taznakht" class="img-fluid rounded shadow-sm">
                    <div class="row mt-3">
                        <div class="col-3"><img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=100&h=100&fit=crop" class="img-fluid rounded cursor-pointer" style="cursor: pointer;"></div>
                        <div class="col-3"><img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=100&h=100&fit=crop" class="img-fluid rounded cursor-pointer" style="cursor: pointer;"></div>
                        <div class="col-3"><img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=100&h=100&fit=crop" class="img-fluid rounded cursor-pointer" style="cursor: pointer;"></div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-7">
                    <h1 class="mb-2" style="color: var(--primary-color);">Tapis Taznakht Vintage</h1>
                    
                    <!-- Rating -->
                    <div class="mb-3">
                        <span style="color: var(--gold); font-size: 1.2rem;">★★★★★</span>
                        <span class="text-muted ms-2">(127 avis)</span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <h3 style="color: var(--gold);">2,499 DH</h3>
                        <p class="text-muted"><s>3,299 DH</s> -24% de réduction</p>
                    </div>

                    <!-- Description -->
                    <p class="mb-4">Magnifique tapis traditionnellement tissé en laine 100% naturelle selon les techniques ancestrales berbères. Ce tapis vintage provient de la région de Taznakht, célèbre pour sa tradition de tissage.</p>

                    <!-- Product Details -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Caractéristiques:</h5>
                        <ul class="list-unstyled">
                            <li><strong>Matériau:</strong> Laine 100% naturelle</li>
                            <li><strong>Dimensions:</strong> 200 x 130 cm</li>
                            <li><strong>Région:</strong> Taznakht, Atlas</li>
                            <li><strong>Artisan:</strong> Fatima Bennani</li>
                            <li><strong>Année:</strong> Années 1990</li>
                            <li><strong>Motif:</strong> Géométrique traditionnel</li>
                        </ul>
                    </div>

                    <!-- Quantity Selector -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Quantité:</label>
                        <div class="input-group" style="width: 150px;">
                            <button class="btn btn-outline-secondary" type="button">−</button>
                            <input type="number" class="form-control text-center" value="1" min="1">
                            <button class="btn btn-outline-secondary" type="button">+</button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mb-5">
                        <button class="btn btn-primary btn-lg fw-bold" style="flex: 1;">Ajouter au panier</button>
                        <button class="btn btn-outline-primary btn-lg" style="width: 60px;">♥</button>
                    </div>

                    <!-- Additional Info -->
                    <div class="alert alert-info">
                        <strong>Livraison gratuite</strong> pour les commandes de plus de 500 DH
                    </div>
                </div>
            </div>

            <!-- Historical Story -->
            <div class="row mt-5">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-3" style="color: var(--primary-color);">Histoire et Significance</h3>
                    <p class="text-justify">Ce tapis Taznakht représente plusieurs générations de savoir-faire traditionnel. Les tapis de Taznakht sont parmi les plus respectés de l'artisanat marocain. Ils sont tissés à main à partir de laine locale, teinte naturellement avec des plantes locales.</p>
                    <p class="text-justify">Les motifs géométriques ont une signification particulière dans la culture amazighe - chaque motif raconte une histoire et représente des aspects de la vie quotidienne. Ce tapis vintage a été créé dans les années 1990 et porte les marques de l'authenticité.</p>
                    <p class="text-justify">Chaque tapis est unique, avec ses propres variations de couleur et de motifs. L'imperfection est ce qui rend ces pièces précieuses - elle est le reflet du processus naturel et artisanal de création.</p>
                </div>

                <!-- Artisan Info -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                            <h5 class="fw-bold">Fatima Bennani</h5>
                            <p class="text-muted small">Tisserand de Taznakht</p>
                            <p class="text-justify small text-muted">Fatima tisse depuis 30 ans, utilisant les techniques transmises par sa grand-mère. Son travail est reconnu pour sa qualité exceptionnelle.</p>
                            <a href="sellers.html" class="btn btn-sm btn-outline-primary">Voir plus de produits</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div class="row mt-5">
                <div class="col-12 mb-4">
                    <h3 class="fw-bold" style="color: var(--primary-color);">Produits Similaires</h3>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=300&h=300&fit=crop" alt="Tapis">
                        </div>
                        <div class="product-content">
                            <h5 class="product-name">Tapis Midelt</h5>
                            <p class="product-price">1,899 DH</p>
                            <button class="btn btn-sm btn-outline-primary">Voir</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=300&h=300&fit=crop" alt="Tapis">
                        </div>
                        <div class="product-content">
                            <h5 class="product-name">Tapis Ourika</h5>
                            <p class="product-price">2,199 DH</p>
                            <button class="btn btn-sm btn-outline-primary">Voir</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=300&h=300&fit=crop" alt="Tapis">
                        </div>
                        <div class="product-content">
                            <h5 class="product-name">Tapis Berber</h5>
                            <p class="product-price">1,699 DH</p>
                            <button class="btn btn-sm btn-outline-primary">Voir</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1609039479326-ce7f5d2667c9?w=300&h=300&fit=crop" alt="Tapis">
                        </div>
                        <div class="product-content">
                            <h5 class="product-name">Tapis Azemmour</h5>
                            <p class="product-price">2,299 DH</p>
                            <button class="btn btn-sm btn-outline-primary">Voir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        <div class="container text-center">
            <p class="text-muted small">&copy; 2026 Turath. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
