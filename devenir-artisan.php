<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscription à Turath - Devenir vendeur artisan">
    <title>Inscription - Turath</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include 'nav.php'; ?>
    <!-- Registration Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card shadow-lg border-0" style="border-radius: 15px;">
                        <div class="card-body p-5">
                            <h2 class="text-center mb-4" style="color: var(--primary-color);">Créer un compte</h2>
                            
                            <form id="registerForm" method="POST" action="traitement_artisan.php" enctype="multipart/form-data">
    <div class="row">
        <h5 class="mb-3" style="color: var(--primary-color);">Informations Personnelles</h5>
        
        <div class="col-md-12 mb-4">
            <label for="fullName" class="form-label fw-600">Nom complet</label>
            <input type="text" name="nom_complet" class="form-control form-control-lg" id="fullName" placeholder="Votre nom complet" required>
        </div>

        <div class="col-md-12 mb-4">
            <label for="regEmail" class="form-label fw-600">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" id="regEmail" placeholder="vous@exemple.com" required>
        </div>

        <div class="col-md-6 mb-4">
            <label class="form-label fw-600">Téléphone</label>
            <input type="tel" name="telephone" class="form-control form-control-lg" placeholder="06XXXXXXXX" required>
        </div>
        <div class="col-md-6 mb-4">
            <label class="form-label fw-600">Ville</label>
            <input type="text" name="ville" class="form-control form-control-lg" placeholder="Ex: Fès" required>
        </div>

        <div class="col-md-12 mb-4">
            <label for="regPassword" class="form-label fw-600">Mot de passe</label>
            <input type="password" name="password" class="form-control form-control-lg" id="regPassword" placeholder="Minimum 8 caractères" required>
            <div class="mt-2">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-danger" id="strengthBar" role="progressbar" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <label for="confirmPassword" class="form-label fw-600">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" class="form-control form-control-lg" id="confirmPassword" placeholder="Répétez votre mot de passe" required>
        </div>

        <div class="col-md-12 mb-4">
            <div class="p-4 rounded shadow-sm" style="background-color: #fdfaf8; border: 1px solid #eee;">
                <h5 class="mb-4" style="color: var(--secondary-color);">Détails de votre Boutique</h5>
                
                <div class="mb-3">
                    <label class="form-label fw-600">Nom de la boutique</label>
                    <input type="text" name="nom_boutique" class="form-control" placeholder="Ex: Les Tapis de l'Atlas" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-600">Spécialité</label>
                    <select name="specialite" class="form-select" required>
                        <option value="">Sélectionnez votre métier...</option>
                        <option value="Poterie">Poterie</option>
                        <option value="Tapis">Tapis</option>
                        <option value="Textiles">Textiles</option>
                        <option value="Menuiserie">Menuiserie</option>
                        <option value="Cuir">Cuir</option>
                        <option value="Bijoux">Bijoux</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-600">Votre Histoire (Bio)</label>
                    <textarea name="bio_historique" class="form-control" rows="3" placeholder="Parlez-nous de votre savoir-faire..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-600">Photo de profil ou Logo (Avatar)</label>
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                </div>
            </div>
        </div>

        <input type="hidden" name="role" value="artisan">

        <div class="col-md-12 mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label" for="terms">
                    J'accepte les <a href="#" style="color: var(--gold);">conditions d'utilisation</a>
                </label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
        Créer mon compte Artisan
    </button>

    <div class="alert alert-success d-none mt-3" id="successAlert">
        Inscription réussie! Redirection en cours...
    </div>
</form>

                            <!-- Login Link -->
                            <div class="text-center mt-4">
                                <p>Vous avez déjà un compte? <a href="login.php" style="color: var(--gold); font-weight: bold;">Se connecter</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/auth.js"></script>
</body>
</html>
