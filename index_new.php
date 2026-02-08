<?php
// Configuration du site
$nomSite = "BURKINGO";
$slogan = "Transport et Livraison en toute confiance";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_home.css">
    <title><?php echo $nomSite; ?> - <?php echo $slogan; ?></title>
    <meta name="description" content="<?php echo $slogan; ?>">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <h1>BURKINGO <span>≫</span></h1>
                <span class="logo-accent"></span>
            </div>
            
            <nav class="main-nav">
                <a href="index_new.php" class="nav-link active">Accueil</a>
                <a href="commande_taxi.php" class="nav-link">Commander un taxi</a>
                <a href="Livraison.php" class="nav-link">Faire une livraison</a>
                <a href="connexion.php" class="nav-link nav-cta">Devenir partenaire</a>
            </nav>

            <!-- Menu burger pour mobile -->
            <button class="menu-toggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="hero-section" id="accueil">
            <div class="hero-container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h2 class="hero-title">Avancer ensemble, se déplacer avec confiance, livrer avec dignité</h2>
                        <p class="hero-subtitle">Votre solution de transport et de livraison au Burkina Faso</p>
                        <div class="hero-buttons">
                            <a href="taxi.php" class="btn btn-primary">Commander un taxi</a>
                            <a href="livraison.php" class="btn btn-secondary">Faire une livraison</a>
                        </div>
                    </div>
                    
                    <div class="hero-image">
                        <div class="image-wrapper">
                            <img src="images/WhatsApp Image 2026-01-26 at 18.24.38.jpeg" alt="Service BurkinGo" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="services-section">
            <div class="services-container">
                <h2 class="section-title">Nos Services</h2>
                <p class="section-subtitle">Des solutions adaptées à tous vos besoins de mobilité</p>
                
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-image">
                            <img src="images/taxi1.jpg" alt="Service Taxi">
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Commander un taxi</h3>
                            <p class="service-description">Déplacements rapides et sécurisés dans toute la ville</p>
                            <a href="taxi.php" class="service-link">
                                <span>Accéder au service</span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="service-image">
                            <img src="images/livreur.jpg" alt="Service Livraison">
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Faire une livraison</h3>
                            <p class="service-description">Livraison express de vos colis et documents</p>
                            <a href="livraison.php" class="service-link">
                                <span>Accéder au service</span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="service-image">
                            <img src="images/connexion.jpg" alt="Espace Professionnel">
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Espace Taximan</h3>
                            <p class="service-description">Rejoignez notre réseau de chauffeurs professionnels</p>
                            <a href="connexion.php" class="service-link">
                                <span>Connexion</span>
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Courses effectuées</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Clients satisfaits</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Chauffeurs partenaires</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Service disponible</div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-container">
                <h2 class="cta-title">Prêt à partir ?</h2>
                <p class="cta-text">Commandez votre course en quelques clics</p>
                <a href="taxi.php" class="btn btn-cta">Commencer maintenant</a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3 class="footer-title">BURKINGO</h3>
                    <p class="footer-text">Transport et livraison en toute confiance au Burkina Faso</p>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-heading">Services</h4>
                    <ul class="footer-links">
                        <li><a href="taxi.php">Commander un taxi</a></li>
                        <li><a href="livraison.php">Faire une livraison</a></li>
                        <li><a href="connexion.php">Devenir partenaire</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-heading">Contact</h4>
                    <ul class="footer-links">
                        <li>Ouagadougou, Burkina Faso</li>
                        <li>+226 XX XX XX XX</li>
                        <li>contact@burkingo.bf</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 BURKINGO. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="script_home.js"></script>
</body>
</html>
