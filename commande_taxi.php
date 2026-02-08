<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commander un Taxi - BurkinGo</title>
    <style>
        /* ==================== */
        /* VARIABLES & RESET    */
        /* ==================== */

        :root {
            /* Couleurs principales */
            --color-primary: #1a1a1a;
            --color-secondary: #2d2d2d;
            --color-accent: #ff6b35;
            --color-text: #333333;
            --color-text-light: #666666;
            --color-bg: #ffffff;
            --color-bg-light: #f8f9fa;
            --color-border: #e0e0e0;
            --color-success: #28a745;
            
            /* Typographie */
            --font-primary: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            --font-size-base: 16px;
            --line-height-base: 1.6;
            
            /* Espacements */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 2rem;
            --spacing-lg: 3rem;
            --spacing-xl: 4rem;
            
            /* Transitions */
            --transition-fast: 0.2s ease;
            --transition-medium: 0.3s ease;
            
            /* Ombres */
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            font-size: var(--font-size-base);
            line-height: var(--line-height-base);
            color: var(--color-text);
            background-color: var(--color-bg);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: var(--color-bg);
            box-shadow: var(--shadow-sm);
            z-index: 1000;
            transition: box-shadow var(--transition-medium);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #c2500d;
            letter-spacing: 1.5px;
        }

        .logo h1 span {
            color: #eba911;
        }
        
        .logo-accent {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: var(--color-accent);
            margin-left: 4px;
            border-radius: 2px;
        }

        .main-nav {
            display: flex;
            gap: var(--spacing-md);
            align-items: center;
        }

        .nav-link {
            font-weight: 500;
            color: var(--color-text);
            transition: color var(--transition-fast);
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #c2500d;
            transition: width var(--transition-medium);
        }

        .nav-link:hover,
        .nav-link.active {
            color: #c2500d;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-cta {
            background-color: #eba911;
            color: white;
            padding: 0.625rem 1.5rem;
            border-radius: 6px;
            transition: all var(--transition-medium);
        }

        .nav-cta::after {
            display: none;
        }

        .nav-cta:hover {
            background-color: var(--color-accent);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 4px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
        }

        .menu-toggle span {
            width: 24px;
            height: 2px;
            background-color: var(--color-primary);
            transition: all var(--transition-medium);
        }

        /* Hero Section Taxi */
        .taxi-hero {
            width: 100%;
            height: 650px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('images/Gemini_Generated_Image_bxr5rebxr5rebxr5.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding-top: 80px;
        }

        .taxi-hero .container {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
            padding: 0 20px;
        }

        .taxi-hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            color: #eba911;
        }

        .taxi-hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.6);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .stat-item {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
            min-width: 150px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #eba911;
        }

        .stat-label {
            font-size: 1rem;
            margin-top: 5px;
        }

        /* Séparateur entre hero et formulaire */
        .hero-separator {
            width: 100%;
            height: 80px;
            background-color: #fff;
            position: relative;
            margin-top: -40px;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
            box-shadow: 0 -10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Section formulaire */
        .form-section {
            padding: 3rem 0;
            min-height: 100vh;
        }

        .form-wrapper {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Sidebar */
        .sidebar-pricing {
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .pricing-card,
        .vehicle-types,
        .why-choose {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .pricing-card h3,
        .vehicle-types h3,
        .why-choose h3 {
            color: var(--color-secondary);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .price-display {
            text-align: center;
            padding: 2rem;
            background: #eba911;
            border-radius: 12px;
            color: white;
            margin-bottom: 1rem;
        }

        .price-amount {
            font-size: 3rem;
            font-weight: bold;
            display: block;
        }

        .price-currency {
            font-size: 1.2rem;
        }

        .price-details {
            font-size: 0.9rem;
            color: #666;
            text-align: center;
        }

        .vehicle-grid {
            display: grid;
            gap: 1rem;
        }

        .vehicle-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border: 2px solid var(--color-border);
            border-radius: 10px;
            cursor: pointer;
            transition: all var(--transition-medium);
        }

        .vehicle-card:hover {
            border-color: var(--color-accent);
        }

        .vehicle-card.selected {
            border-color: var(--color-accent);
            background: rgba(255, 107, 53, 0.05);
        }

        .vehicle-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
            border-radius: 8px;
            font-weight: bold;
        }

        .vehicle-info h4 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .vehicle-info p {
            font-size: 0.85rem;
            color: #666;
        }

        .why-choose ul {
            list-style: none;
            padding: 0;
        }

        .why-choose ul li {
            padding: 0.5rem 0;
            color: #555;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Formulaire principal */
        .main-form {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .step-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .step-icon {
            font-size: 2rem;
            background: #eba911;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: white;
            font-weight: bold;
        }

        .step-header h2 {
            color: var(--color-secondary);
            margin-bottom: 0.3rem;
        }

        .step-header p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group-delivery {
            display: flex;
            flex-direction: column;
        }

        .form-group-delivery.full-width {
            grid-column: 1 / -1;
        }

        .form-group-delivery label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--color-secondary);
        }

        .required {
            color: #FF6B35;
            font-size: 1.2rem;
        }

        .form-group-delivery input,
        .form-group-delivery select,
        .form-group-delivery textarea {
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group-delivery input:focus,
        .form-group-delivery select:focus,
        .form-group-delivery textarea:focus {
            outline: none;
            border-color: #FF6B35;
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        /* Options de trajet */
        .trip-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .trip-card {
            position: relative;
            cursor: pointer;
        }

        .trip-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .trip-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            padding: 1.5rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s;
            background: white;
            text-align: center;
        }

        .trip-icon {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }

        .trip-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #333;
        }

        .trip-price {
            font-size: 0.8rem;
            color: #666;
        }

        .trip-card input[type="radio"]:checked + .trip-content {
            border-color: #FF6B35;
            background: rgba(255, 107, 53, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.2);
        }

        /* Options supplémentaires */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .option-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .option-item input[type="checkbox"] {
            margin-right: 0;
        }

        .option-item:hover {
            border-color: #FF6B35;
        }

        .option-item.selected {
            border-color: #FF6B35;
            background: rgba(255, 107, 53, 0.05);
        }

        .option-price {
            margin-left: auto;
            font-weight: 600;
            color: #FF6B35;
        }

        /* Localisation */
        .location-group {
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }

        .location-group select {
            flex: 1;
        }

        .btn-location {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-location:hover {
            background: #1a252f;
        }

        .location-status {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Boutons de navigation */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #f0f0f0;
        }

        .btn-prev,
        .btn-next,
        .btn-submit {
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-prev {
            background: #f0f0f0;
            color: #333;
        }

        .btn-next,
        .btn-submit {
            background: #FF6B35;
            color: white;
            margin-left: auto;
        }

        .btn-next:hover,
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 107, 53, 0.4);
        }

        /* Barre de progression */
        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #f0f0f0;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
            position: relative;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
            z-index: 1;
            transition: all 0.3s;
        }

        .step-label {
            font-size: 0.8rem;
            color: #999;
            font-weight: 600;
        }

        .progress-step.active .step-circle {
            background: #eba911;
            color: white;
        }

        .progress-step.active .step-label {
            color: #FF6B35;
        }

        /* Footer */
        footer {
            background-color: var(--color-primary);
            color: var(--color-bg);
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .form-wrapper {
                grid-template-columns: 1fr;
            }
            
            .sidebar-pricing {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .taxi-hero h1 {
                font-size: 2rem;
            }
            
            .hero-stats {
                gap: 20px;
            }
            
            .stat-item {
                min-width: 120px;
                padding: 15px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .trip-options {
                grid-template-columns: 1fr;
            }
            
            .options-grid {
                grid-template-columns: 1fr;
            }
            
            .location-group {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .vehicle-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                <a href="index_new.php" class="nav-link">Accueil</a>
                <a href="taxi.php" class="nav-link active">Commander un taxi</a>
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
    <section class="taxi-hero">
        <div class="container">
            <div class="hero-content-delivery">
                <h1>Service de Taxi Premium</h1>
                <p>Déplacez-vous en toute sécurité et confort partout à Ouagadougou</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">500F/km</div>
                        <div class="stat-label">Tarif standard</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Service disponible</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10min</div>
                        <div class="stat-label">Délai moyen</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Séparateur design -->
    <div class="hero-separator"></div>

    <!-- Section Formulaire -->
    <section class="form-section">
        <div class="container">
            <div class="form-wrapper">
                <!-- Sidebar -->
                <div class="sidebar-pricing">
                    <div class="pricing-card">
                        <h3>Estimation du prix</h3>
                        <div class="price-display">
                            <span class="price-amount" id="priceEstimate">0</span>
                            <span class="price-currency">FCFA</span>
                        </div>
                        <div class="price-details" id="priceDetails">
                            <p>Remplissez le formulaire pour une estimation</p>
                        </div>
                        <div id="distanceInfo" class="price-details" style="margin-top: 1rem;"></div>
                    </div>

                    <div class="vehicle-types">
                        <h3>Types de véhicules</h3>
                        <div class="vehicle-grid">
                            <div class="vehicle-card" data-type="berline">
                                <div class="vehicle-icon">B</div>
                                <div class="vehicle-info">
                                    <h4>Berline</h4>
                                    <p>1-4 passagers</p>
                                </div>
                            </div>
                            <div class="vehicle-card" data-type="suv">
                                <div class="vehicle-icon">S</div>
                                <div class="vehicle-info">
                                    <h4>SUV</h4>
                                    <p>1-6 passagers</p>
                                </div>
                            </div>
                            <div class="vehicle-card" data-type="minibus">
                                <div class="vehicle-icon">M</div>
                                <div class="vehicle-info">
                                    <h4>Minibus</h4>
                                    <p>1-12 passagers</p>
                                </div>
                            </div>
                            <div class="vehicle-card" data-type="moto">
                                <div class="vehicle-icon">M</div>
                                <div class="vehicle-info">
                                    <h4>Moto</h4>
                                    <p>1 passager</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="why-choose">
                        <h3>Pourquoi nous choisir ?</h3>
                        <ul>
                            <li>✓ Chauffeurs vérifiés</li>
                            <li>✓ Véhicules entretenus</li>
                            <li>✓ Paiements sécurisés</li>
                            <li>✓ Trajet optimisé</li>
                        </ul>
                    </div>
                </div>

                <!-- Formulaire principal -->
                <div class="main-form">
                    <form id="taxiForm" action="traitement_taxi.php" method="POST">
                        
                        <!-- Étape 1: Informations client -->
                        <div class="form-step active" data-step="1">
                            <div class="step-header">
                                <div class="step-icon">1</div>
                                <div>
                                    <h2>Informations client</h2>
                                    <p>Vos coordonnées</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery">
                                    <label for="client_nom">
                                        Nom complet <span class="required">*</span>
                                    </label>
                                    <input type="text" id="client_nom" name="client_nom" required placeholder="Ex: Ouedraogo Jean">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="client_telephone">
                                        Téléphone <span class="required">*</span>
                                    </label>
                                    <input type="tel" id="client_telephone" name="client_telephone" required placeholder="+226 70 12 34 56">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="client_email">
                                        Email
                                    </label>
                                    <input type="email" id="client_email" name="client_email" placeholder="exemple@email.com">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="nombre_passagers">
                                        Nombre de passagers <span class="required">*</span>
                                    </label>
                                    <select id="nombre_passagers" name="nombre_passagers" required onchange="updateVehicleSelection()">
                                        <option value="">Sélectionner...</option>
                                        <option value="1">1 passager</option>
                                        <option value="2">2 passagers</option>
                                        <option value="3">3 passagers</option>
                                        <option value="4">4 passagers</option>
                                        <option value="5">5 passagers</option>
                                        <option value="6">6 passagers</option>
                                        <option value="7">7+ passagers</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-next" onclick="nextStep(1)">
                                    Suivant →
                                </button>
                            </div>
                        </div>

                        <!-- Étape 2: Prise en charge -->
                        <div class="form-step" data-step="2">
                            <div class="step-header">
                                <div class="step-icon">2</div>
                                <div>
                                    <h2>Point de départ</h2>
                                    <p>Où souhaitez-vous être pris en charge ?</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label for="quartier_depart">
                                        Quartier de départ <span class="required">*</span>
                                    </label>
                                    <div class="location-group">
                                        <select id="quartier_depart" name="quartier_depart" required onchange="updatePrice()">
                                            <option value="">Sélectionnez un quartier</option>
                                            <option value="plateau">Plateau</option>
                                            <option value="cocody">Cocody</option>
                                            <option value="yopougon">Yopougon</option>
                                            <option value="abobo">Abobo</option>
                                            <option value="adjame">Adjamé</option>
                                            <option value="koumassi">Koumassi</option>
                                            <option value="marcory">Marcory</option>
                                            <option value="treichville">Treichville</option>
                                            <option value="attecoube">Attécoubé</option>
                                            <option value="port-bouet">Port-Bouët</option>
                                        </select>
                                        <button type="button" class="btn-location" id="btnLocationDepart">
                                            Localisation auto
                                        </button>
                                    </div>
                                    <div class="location-status" id="locationStatusDepart"></div>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="adresse_depart">
                                        Adresse précise <span class="required">*</span>
                                    </label>
                                    <input type="text" id="adresse_depart" name="adresse_depart" required 
                                           placeholder="Ex: Rue 123, immeuble 2ème étage" onchange="updatePrice()">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="repere_depart">
                                        Point de repère
                                    </label>
                                    <input type="text" id="repere_depart" name="repere_depart" 
                                           placeholder="Ex: Devant la banque">
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-prev" onclick="prevStep(2)">
                                    ← Précédent
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep(2)">
                                    Suivant →
                                </button>
                            </div>
                        </div>

                        <!-- Étape 3: Destination -->
                        <div class="form-step" data-step="3">
                            <div class="step-header">
                                <div class="step-icon">3</div>
                                <div>
                                    <h2>Destination</h2>
                                    <p>Où souhaitez-vous aller ?</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label for="quartier_arrivee">
                                        Quartier d'arrivée <span class="required">*</span>
                                    </label>
                                    <div class="location-group">
                                        <select id="quartier_arrivee" name="quartier_arrivee" required onchange="updatePrice()">
                                            <option value="">Sélectionnez un quartier</option>
                                            <option value="plateau">Plateau</option>
                                            <option value="cocody">Cocody</option>
                                            <option value="yopougon">Yopougon</option>
                                            <option value="abobo">Abobo</option>
                                            <option value="adjame">Adjamé</option>
                                            <option value="koumassi">Koumassi</option>
                                            <option value="marcory">Marcory</option>
                                            <option value="treichville">Treichville</option>
                                            <option value="attecoube">Attécoubé</option>
                                            <option value="port-bouet">Port-Bouët</option>
                                        </select>
                                        <button type="button" class="btn-location" id="btnLocationArrivee">
                                            Localisation auto
                                        </button>
                                    </div>
                                    <div class="location-status" id="locationStatusArrivee"></div>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="adresse_arrivee">
                                        Adresse précise <span class="required">*</span>
                                    </label>
                                    <input type="text" id="adresse_arrivee" name="adresse_arrivee" required 
                                           placeholder="Ex: Avenue 456, près du marché" onchange="updatePrice()">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="repere_arrivee">
                                        Point de repère
                                    </label>
                                    <input type="text" id="repere_arrivee" name="repere_arrivee" 
                                           placeholder="Ex: À côté de l'hôpital">
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-prev" onclick="prevStep(3)">
                                    ← Précédent
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep(3)">
                                    Suivant →
                                </button>
                            </div>
                        </div>

                        <!-- Étape 4: Détails du trajet -->
                        <div class="form-step" data-step="4">
                            <div class="step-header">
                                <div class="step-icon">4</div>
                                <div>
                                    <h2>Détails du trajet</h2>
                                    <p>Options et préférences</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label>Type de trajet <span class="required">*</span></label>
                                    <div class="trip-options">
                                        <label class="trip-card">
                                            <input type="radio" name="type_trajet" value="simple" required onchange="updatePrice()">
                                            <div class="trip-content">
                                                <span class="trip-icon">🚕</span>
                                                <span class="trip-name">Simple course</span>
                                                <span class="trip-price">Tarif standard</span>
                                            </div>
                                        </label>
                                        <label class="trip-card">
                                            <input type="radio" name="type_trajet" value="aller-retour" required onchange="updatePrice()">
                                            <div class="trip-content">
                                                <span class="trip-icon">↔️</span>
                                                <span class="trip-name">Aller-retour</span>
                                                <span class="trip-price">+50% du retour</span>
                                            </div>
                                        </label>
                                        <label class="trip-card">
                                            <input type="radio" name="type_trajet" value="location" required onchange="updatePrice()">
                                            <div class="trip-content">
                                                <span class="trip-icon">⏱️</span>
                                                <span class="trip-name">À l'heure</span>
                                                <span class="trip-price">3000F/heure</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="date_prise_en_charge">
                                        Date et heure de prise en charge <span class="required">*</span>
                                    </label>
                                    <div class="form-grid">
                                        <div class="form-group-delivery">
                                            <select name="prise_en_charge_type" required onchange="toggleDateTimeField()">
                                                <option value="">Type...</option>
                                                <option value="immediate">Immédiate</option>
                                                <option value="programmee">Programmée</option>
                                            </select>
                                        </div>
                                        <div class="form-group-delivery">
                                            <input type="date" id="date_course" name="date_course" min="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        <div class="form-group-delivery">
                                            <input type="time" id="heure_course" name="heure_course">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label>Options supplémentaires</label>
                                    <div class="options-grid">
                                        <label class="option-item">
                                            <input type="checkbox" name="option_climatisation" value="climatisation" onchange="toggleOption(this)">
                                            <span>Climatisation</span>
                                            <span class="option-price">+500F</span>
                                        </label>
                                        <label class="option-item">
                                            <input type="checkbox" name="option_siege_bebe" value="siege_bebe" onchange="toggleOption(this)">
                                            <span>Siège bébé</span>
                                            <span class="option-price">+1000F</span>
                                        </label>
                                        <label class="option-item">
                                            <input type="checkbox" name="option_animaux" value="animaux" onchange="toggleOption(this)">
                                            <span>Animaux acceptés</span>
                                            <span class="option-price">+500F</span>
                                        </label>
                                        <label class="option-item">
                                            <input type="checkbox" name="option_bagages" value="bagages" onchange="toggleOption(this)">
                                            <span>Bagages nombreux</span>
                                            <span class="option-price">+500F</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-prev" onclick="prevStep(4)">
                                    ← Précédent
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep(4)">
                                    Suivant →
                                </button>
                            </div>
                        </div>

                        <!-- Étape 5: Paiement et confirmation -->
                        <div class="form-step" data-step="5">
                            <div class="step-header">
                                <div class="step-icon">5</div>
                                <div>
                                    <h2>Paiement et confirmation</h2>
                                    <p>Finalisez votre commande</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label>Mode de paiement <span class="required">*</span></label>
                                    <select name="mode_paiement" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="espece">Espèce</option>
                                        <option value="mobile_money">Mobile Money</option>
                                        <option value="carte">Carte bancaire</option>
                                    </select>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="notes_chauffeur">
                                        Notes pour le chauffeur
                                    </label>
                                    <textarea id="notes_chauffeur" name="notes_chauffeur" rows="3" 
                                              placeholder="Ex: Appeler à l'arrivée, porte arrière droite cassée..."></textarea>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label class="option-item" style="border: none; padding: 0;">
                                        <input type="checkbox" name="conditions" required>
                                        <span>J'accepte les conditions générales d'utilisation</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-prev" onclick="prevStep(5)">
                                    ← Précédent
                                </button>
                                <button type="submit" class="btn-submit">
                                    Confirmer la commande
                                </button>
                            </div>
                        </div>

                        <!-- Barre de progression -->
                        <div class="progress-bar">
                            <div class="progress-step active" data-step="1">
                                <div class="step-circle">1</div>
                                <div class="step-label">Client</div>
                            </div>
                            <div class="progress-step" data-step="2">
                                <div class="step-circle">2</div>
                                <div class="step-label">Départ</div>
                            </div>
                            <div class="progress-step" data-step="3">
                                <div class="step-circle">3</div>
                                <div class="step-label">Arrivée</div>
                            </div>
                            <div class="progress-step" data-step="4">
                                <div class="step-circle">4</div>
                                <div class="step-label">Options</div>
                            </div>
                            <div class="progress-step" data-step="5">
                                <div class="step-circle">5</div>
                                <div class="step-label">Paiement</div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 BurkinGo - Tous droits réservés</p>
        </div>
    </footer>

    <script>
        // Variables globales
        let currentStep = 1;
        let selectedVehicle = 'berline';
        let selectedOptions = [];

        // Navigation entre les étapes
        function nextStep(step) {
            if (validateStep(step)) {
                document.querySelector(`.form-step[data-step="${step}"]`).classList.remove('active');
                document.querySelector(`.progress-step[data-step="${step}"]`).classList.remove('active');
                
                currentStep = step + 1;
                document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.add('active');
                document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('active');
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
                updatePrice();
            }
        }

        function prevStep(step) {
            document.querySelector(`.form-step[data-step="${step}"]`).classList.remove('active');
            document.querySelector(`.progress-step[data-step="${step}"]`).classList.remove('active');
            
            currentStep = step - 1;
            document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.add('active');
            document.querySelector(`.progress-step[data-step="${currentStep}"]`).classList.add('active');
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function validateStep(step) {
            const currentStepElement = document.querySelector(`.form-step[data-step="${step}"]`);
            const inputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value && input.type !== 'radio' && input.type !== 'checkbox') {
                    isValid = false;
                    input.style.borderColor = '#dc3545';
                } else if (input.type === 'radio') {
                    const radioGroup = currentStepElement.querySelectorAll(`input[name="${input.name}"]`);
                    const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                    if (!isChecked) {
                        isValid = false;
                    }
                }
            });
            
            if (!isValid) {
                alert('Veuillez remplir tous les champs obligatoires');
            }
            
            return isValid;
        }

        // Gestion des véhicules
        document.querySelectorAll('.vehicle-card').forEach(card => {
            card.addEventListener('click', function() {
                // Retirer la sélection précédente
                document.querySelectorAll('.vehicle-card').forEach(c => {
                    c.classList.remove('selected');
                });
                
                // Ajouter la sélection
                this.classList.add('selected');
                selectedVehicle = this.dataset.type;
                updatePrice();
            });
        });

        // Gestion des options
        function toggleOption(checkbox) {
            const optionItem = checkbox.closest('.option-item');
            if (checkbox.checked) {
                optionItem.classList.add('selected');
                if (!selectedOptions.includes(checkbox.value)) {
                    selectedOptions.push(checkbox.value);
                }
            } else {
                optionItem.classList.remove('selected');
                selectedOptions = selectedOptions.filter(opt => opt !== checkbox.value);
            }
            updatePrice();
        }

        // Mise à jour de la sélection du véhicule selon le nombre de passagers
        function updateVehicleSelection() {
            const passagers = parseInt(document.getElementById('nombre_passagers').value) || 1;
            
            // Retirer toutes les sélections
            document.querySelectorAll('.vehicle-card').forEach(c => {
                c.classList.remove('selected');
            });
            
            // Sélectionner automatiquement selon le nombre de passagers
            let vehicleType = 'berline';
            if (passagers === 1) {
                vehicleType = 'moto';
            } else if (passagers <= 4) {
                vehicleType = 'berline';
            } else if (passagers <= 6) {
                vehicleType = 'suv';
            } else {
                vehicleType = 'minibus';
            }
            
            // Sélectionner la carte correspondante
            const selectedCard = document.querySelector(`.vehicle-card[data-type="${vehicleType}"]`);
            if (selectedCard) {
                selectedCard.classList.add('selected');
                selectedVehicle = vehicleType;
            }
            
            updatePrice();
        }

        // Calcul du prix
        function updatePrice() {
            let price = 0;
            let details = '';
            let distance = 0;
            
            // Base selon le type de véhicule
            const vehiclePrices = {
                'berline': 1000,
                'suv': 1500,
                'minibus': 2000,
                'moto': 500
            };
            
            const basePrice = vehiclePrices[selectedVehicle] || 1000;
            price += basePrice;
            details += `Base (${selectedVehicle}): ${basePrice.toLocaleString()} FCFA<br>`;
            
            // Calcul de la distance (simulée)
            const depart = document.getElementById('quartier_depart').value;
            const arrivee = document.getElementById('quartier_arrivee').value;
            
            if (depart && arrivee) {
                // Simulation de distance basée sur les quartiers
                distance = calculateDistance(depart, arrivee);
                const distancePrice = distance * 500; // 500FCFA par km
                price += distancePrice;
                details += `Distance (${distance} km): ${distancePrice.toLocaleString()} FCFA<br>`;
                
                // Afficher l'info de distance
                document.getElementById('distanceInfo').innerHTML = 
                    `<strong>Distance estimée:</strong> ${distance} km`;
            }
            
            // Type de trajet
            const typeTrajet = document.querySelector('input[name="type_trajet"]:checked');
            if (typeTrajet) {
                switch(typeTrajet.value) {
                    case 'aller-retour':
                        price += Math.round(price * 0.5); // +50% pour le retour
                        details += 'Aller-retour: +50%<br>';
                        break;
                    case 'location':
                        price = 3000; // Prix fixe par heure
                        details += 'Location à l\'heure: 3000 FCFA/heure<br>';
                        break;
                }
            }
            
            // Options supplémentaires
            selectedOptions.forEach(option => {
                switch(option) {
                    case 'climatisation':
                        price += 500;
                        details += 'Climatisation: +500 FCFA<br>';
                        break;
                    case 'siege_bebe':
                        price += 1000;
                        details += 'Siège bébé: +1000 FCFA<br>';
                        break;
                    case 'animaux':
                        price += 500;
                        details += 'Animaux: +500 FCFA<br>';
                        break;
                    case 'bagages':
                        price += 500;
                        details += 'Bagages: +500 FCFA<br>';
                        break;
                }
            });
            
            // Afficher le prix
            document.getElementById('priceEstimate').textContent = price.toLocaleString('fr-FR');
            document.getElementById('priceDetails').innerHTML = details;
        }

        // Simulation de calcul de distance entre quartiers
        function calculateDistance(quartier1, quartier2) {
            const distances = {
                'plateau': { 'cocody': 8, 'yopougon': 10, 'abobo': 12, 'adjame': 5, 'koumassi': 7, 'marcory': 6, 'treichville': 4, 'attecoube': 3, 'port-bouet': 9 },
                'cocody': { 'plateau': 8, 'yopougon': 15, 'abobo': 18, 'adjame': 10, 'koumassi': 12, 'marcory': 9, 'treichville': 7, 'attecoube': 6, 'port-bouet': 14 },
                // Ajouter les autres distances...
            };
            
            // Distance par défaut si non trouvée
            if (quartier1 === quartier2) return 5;
            
            if (distances[quartier1] && distances[quartier1][quartier2]) {
                return distances[quartier1][quartier2];
            }
            
            // Distance moyenne par défaut
            return 10;
        }

        // Géolocalisation (mêmes fonctions que pour la livraison)
        function getCurrentLocation(targetSelect, statusElement) {
            if (!navigator.geolocation) {
                statusElement.innerHTML = 'La géolocalisation n\'est pas supportée par votre navigateur';
                return;
            }
            
            statusElement.innerHTML = 'Détection de votre position...';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const simulatedQuartier = simulateQuartierDetection(position.coords.latitude, position.coords.longitude);
                    targetSelect.value = simulatedQuartier;
                    statusElement.innerHTML = '✓ Position détectée: ' + getQuartierName(simulatedQuartier);
                    updatePrice();
                },
                function(error) {
                    let errorMessage = 'Impossible d\'obtenir votre position. ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Permission refusée.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Position indisponible.';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Délai d\'attente dépassé.';
                            break;
                        default:
                            errorMessage += 'Erreur inconnue.';
                    }
                    statusElement.innerHTML = errorMessage;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }

        function simulateQuartierDetection(lat, lng) {
            const quartiers = [
                'plateau', 'cocody', 'yopougon', 'abobo', 
                'adjame', 'koumassi', 'marcory', 'treichville', 
                'attecoube', 'port-bouet'
            ];
            const index = Math.floor((Math.abs(lat) + Math.abs(lng)) * 100) % quartiers.length;
            return quartiers[index];
        }

        function getQuartierName(value) {
            const quartierNames = {
                'plateau': 'Plateau',
                'cocody': 'Cocody',
                'yopougon': 'Yopougon',
                'abobo': 'Abobo',
                'adjame': 'Adjamé',
                'koumassi': 'Koumassi',
                'marcory': 'Marcory',
                'treichville': 'Treichville',
                'attecoube': 'Attécoubé',
                'port-bouet': 'Port-Bouët'
            };
            return quartierNames[value] || value;
        }

        // Gestionnaires d'événements pour les boutons de localisation
        document.getElementById('btnLocationDepart').addEventListener('click', function() {
            const select = document.getElementById('quartier_depart');
            const status = document.getElementById('locationStatusDepart');
            getCurrentLocation(select, status);
        });

        document.getElementById('btnLocationArrivee').addEventListener('click', function() {
            const select = document.getElementById('quartier_arrivee');
            const status = document.getElementById('locationStatusArrivee');
            getCurrentLocation(select, status);
        });

        // Gestion du champ date/heure
        function toggleDateTimeField() {
            const type = document.querySelector('select[name="prise_en_charge_type"]').value;
            const dateField = document.getElementById('date_course');
            const timeField = document.getElementById('heure_course');
            
            if (type === 'programmee') {
                dateField.required = true;
                timeField.required = true;
                dateField.style.display = 'block';
                timeField.style.display = 'block';
            } else {
                dateField.required = false;
                timeField.required = false;
                dateField.style.display = 'none';
                timeField.style.display = 'none';
            }
        }

        // Initialiser
        document.addEventListener('DOMContentLoaded', function() {
            // Sélectionner berline par défaut
            document.querySelector('.vehicle-card[data-type="berline"]').classList.add('selected');
            
            // Mettre à jour le prix initial
            updatePrice();
            
            // Écouter les changements pour mettre à jour le prix
            document.querySelectorAll('#quartier_depart, #quartier_arrivee, #adresse_depart, #adresse_arrivee').forEach(element => {
                element.addEventListener('change', updatePrice);
            });
            
            document.querySelectorAll('input[name="type_trajet"]').forEach(radio => {
                radio.addEventListener('change', updatePrice);
            });
        });
    </script>
</body>
</html>