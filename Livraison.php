<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livraison Express - BurkinGo</title>
    <style>
        /* Variables CSS */
        :root {
            --primary-color: #FF6B35;
            --secondary-color: black;
            --accent-color: #F7931E;
            --dark: #1A1A1A;
            --light: #F5F5F5;
            --white: #FFFFFF;
            --success: #28A745;
        }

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
      
        /* Hero Section */
        .livraison-hero {
            width: 100%;
            height: 650px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('images/Gemini_Generated_Image_3lhlgd3lhlgd3lhl.png');            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding-top: 50px;
        }

        .livraison-hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: inherit;
            filter: blur(4px);
            z-index: 0;
        }

        .livraison-hero .container {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
            padding: 0 20px;
        }

        .livraison-hero h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            color: #eba911;
        }

        .livraison-hero p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.6);
            color: black;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            color: #eba911;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .stat-label {
            font-size: 1rem;
        }      

        .hero-content-delivery h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }

        .hero-content-delivery p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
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
        .why-choose,
        .contact-urgence {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .pricing-card h3 {
            color: var(--secondary-color);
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

        .why-choose h4 {
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }

        .why-choose ul {
            list-style: none;
            padding: 0;
        }

        .why-choose ul li {
            padding: 0.5rem 0;
            color: #555;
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
            color: var(--secondary-color);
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
            color: var(--secondary-color);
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

        /* Type de colis */
        .type-selector {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .type-card {
            position: relative;
            cursor: pointer;
        }

        .type-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .type-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            padding: 1.5rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s;
            background: white;
        }

        .type-icon {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }

        .type-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #333;
        }

        .type-card input[type="radio"]:checked + .type-content {
            border-color: #FF6B35;
            background: rgba(255, 107, 53, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.2);
        }

        /* Options de livraison */
        .delivery-options {
            display: grid;
            gap: 1rem;
        }

        .option-card {
            position: relative;
            cursor: pointer;
        }

        .option-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .option-content {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .option-icon {
            font-size: 1.5rem;
            min-width: 50px;
            text-align: center;
            font-weight: bold;
            color: #333;
        }

        .option-card input[type="radio"]:checked + .option-content {
            border-color: #FF6B35;
            background: rgba(255, 107, 53, 0.05);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.15);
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

        footer {
            background-color: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        /* Nouveaux styles pour les quartiers et localisation */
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

        .btn-location:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
        }

        .location-status {
            font-size: 0.85rem;
            color: #666;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .time-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .time-group input {
            width: 100%;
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
            .hero-content-delivery h1 {
                font-size: 2rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .type-selector {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .location-group {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .time-group {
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
                <a href="index_new.php" class="nav-link ">Accueil</a>
                <a href="commande_taxi.php" class="nav-link">Commander un taxi</a>
                <a href="Livraison.php" class="nav-link active">Faire une livraison</a>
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
    <section class="livraison-hero">
        <div class="container">
            <div class="hero-content-delivery">
                <h1> Service de Livraison Express</h1>
                <p>Livraison rapide et sécurisée partout à Ouagadougou</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">30min</div>
                        <div class="stat-label">Livraison moyenne</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Service disponible</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Satisfaction client</div>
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
                    </div>

                    <div class="why-choose">
                        <h4>Pourquoi nous choisir ?</h4>
                        <ul>
                            <li>Livraison rapide et fiable</li>
                            <li>Suivi en temps réel</li>
                            <li>Coursiers professionnels</li>
                            <li>Service client 24/7</li>
                        </ul>
                    </div>
                    
                    <div class="why-choose">
                        <h4>Tarifs standards</h4>
                        <ul>
                            <li><strong>Document:</strong> 1500 FCFA</li>
                            <li><strong>Nourriture:</strong> 1500 FCFA</li>
                            <li><strong>Colis:</strong> 1000 FCFA</li>
                            <li><strong>Fragile:</strong> 1500 FCFA</li>
                            <li><strong>Léger (&lt;2kg):</strong> +0 FCFA</li>
                            <li><strong>Moyen (2-10kg):</strong> +500 FCFA</li>
                            <li><strong>Lourd (&gt;10kg):</strong> +1000 FCFA</li>
                            <li><strong>Fragile option:</strong> +300 FCFA</li>
                            <li><strong>Immédiate:</strong> +200 FCFA</li>
                        </ul>
                    </div>
                </div>

                <!-- Formulaire principal -->
                <div class="main-form">
                    <form id="deliveryForm" action="traitement_livraison_v2.php" method="POST">
                        
                        <!-- Étape 1: Expéditeur -->
                        <div class="form-step active" data-step="1">
                            <div class="step-header">
                                <div class="step-icon">1</div>
                                <div>
                                    <h2>Informations de l'expéditeur</h2>
                                    <p>Celui qui envoie le colis</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery">
                                    <label for="exp_nom">
                                        Nom complet <span class="required">*</span>
                                    </label>
                                    <input type="text" id="exp_nom" name="exp_nom" required placeholder="Ex: Ouedraogo Jean">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="exp_telephone">
                                        Téléphone <span class="required">*</span>
                                    </label>
                                    <input type="tel" id="exp_telephone" name="exp_telephone" required placeholder="+226 70 12 34 56">
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="quartier_depart">
                                        Quartier de départ <span class="required">*</span>
                                    </label>
                                    <div class="location-group">
                                        <select id="quartier_depart" name="quartier_depart" required>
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
                                    <label for="exp_adresse">
                                        Adresse détaillée de prise en charge <span class="required">*</span>
                                    </label>
                                    <input type="text" id="exp_adresse" name="exp_adresse" required placeholder="Ex: Rue 123, près du marché, bâtiment blanc">
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-next" onclick="nextStep(1)">
                                    Suivant →
                                </button>
                            </div>
                        </div>

                        <!-- Étape 2: Destinataire -->
                        <div class="form-step" data-step="2">
                            <div class="step-header">
                                <div class="step-icon">2</div>
                                <div>
                                    <h2>Informations du destinataire</h2>
                                    <p>Celui qui reçoit le colis</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery">
                                    <label for="dest_nom">
                                        Nom du destinataire <span class="required">*</span>
                                    </label>
                                    <input type="text" id="dest_nom" name="dest_nom" required placeholder="Ex: Sawadogo Marie">
                                </div>

                                <div class="form-group-delivery">
                                    <label for="dest_telephone">
                                        Téléphone <span class="required">*</span>
                                    </label>
                                    <input type="tel" id="dest_telephone" name="dest_telephone" required placeholder="+226 71 23 45 67">
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="quartier_arrivee">
                                        Quartier d'arrivée <span class="required">*</span>
                                    </label>
                                    <div class="location-group">
                                        <select id="quartier_arrivee" name="quartier_arrivee" required>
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
                                    <label for="dest_adresse">
                                        Adresse détaillée de livraison <span class="required">*</span>
                                    </label>
                                    <input type="text" id="dest_adresse" name="dest_adresse" required placeholder="Ex: Avenue 456, immeuble 2ème étage">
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

                        <!-- Étape 3: Détails du colis -->
                        <div class="form-step" data-step="3">
                            <div class="step-header">
                                <div class="step-icon">3</div>
                                <div>
                                    <h2>Détails du colis</h2>
                                    <p>Informations sur le contenu</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label>Type de colis <span class="required">*</span></label>
                                    <div class="type-selector">
                                        <label class="type-card">
                                            <input type="radio" name="type_colis" value="document" required onchange="updatePrice()">
                                            <div class="type-content">
                                                <span class="type-icon">DOC</span>
                                                <span class="type-name">Document</span>
                                                <span class="type-price">1500 FCFA</span>
                                            </div>
                                        </label>
                                        <label class="type-card">
                                            <input type="radio" name="type_colis" value="nourriture" required onchange="updatePrice()">
                                            <div class="type-content">
                                                <span class="type-icon">FOOD</span>
                                                <span class="type-name">Nourriture</span>
                                                <span class="type-price">1500 FCFA</span>
                                            </div>
                                        </label>
                                        <label class="type-card">
                                            <input type="radio" name="type_colis" value="colis" required onchange="updatePrice()">
                                            <div class="type-content">
                                                <span class="type-icon">COL</span>
                                                <span class="type-name">Colis</span>
                                                <span class="type-price">1000 FCFA</span>
                                            </div>
                                        </label>
                                        <label class="type-card">
                                            <input type="radio" name="type_colis" value="fragile" required onchange="updatePrice()">
                                            <div class="type-content">
                                                <span class="type-icon">FRAG</span>
                                                <span class="type-name">Fragile</span>
                                                <span class="type-price">1500 FCFA</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group-delivery full-width">
                                    <label for="description">
                                        Description du colis <span class="required">*</span>
                                    </label>
                                    <textarea id="description" name="description" rows="3" required placeholder="Ex: Documents administratifs, paquet de vêtements..."></textarea>
                                </div>

                                <div class="form-group-delivery">
                                    <label>Poids approximatif <span class="required">*</span></label>
                                    <select name="poids" required onchange="updatePrice()">
                                        <option value="">Sélectionner...</option>
                                        <option value="leger">Léger (&lt;2kg) +0 FCFA</option>
                                        <option value="moyen">Moyen (2-10kg) +500 FCFA</option>
                                        <option value="lourd">Lourd (&gt;10kg) +1000 FCFA</option>
                                    </select>
                                </div>

                                <div class="form-group-delivery">
                                    <label>Colis fragile ? <span class="required">*</span></label>
                                    <select name="fragile" required onchange="updatePrice()">
                                        <option value="">Sélectionner...</option>
                                        <option value="non">Non (+0 FCFA)</option>
                                        <option value="oui">Oui (+300 FCFA)</option>
                                    </select>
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

                        <!-- Étape 4: Horaire -->
                        <div class="form-step" data-step="4">
                            <div class="step-header">
                                <div class="step-icon">4</div>
                                <div>
                                    <h2>Horaire de livraison</h2>
                                    <p>Quand souhaitez-vous la livraison ?</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group-delivery full-width">
                                    <label>Option de livraison <span class="required">*</span></label>
                                    <div class="delivery-options">
                                        <label class="option-card">
                                            <input type="radio" name="option_livraison" value="immediate" required onchange="updatePrice()">
                                            <div class="option-content">
                                                <span class="option-icon">⚡</span>
                                                <div>
                                                    <strong>Livraison immédiate</strong>
                                                    <small>Dans les 30-60 minutes (+200 FCFA)</small>
                                                </div>
                                            </div>
                                        </label>
                                        <label class="option-card">
                                            <input type="radio" name="option_livraison" value="programmee" required onchange="updatePrice()">
                                            <div class="option-content">
                                                <span class="option-icon">📅</span>
                                                <div>
                                                    <strong>Livraison programmée</strong>
                                                    <small>Choisir date et heure (+0 FCFA)</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group-delivery full-width" id="dateTimeFields" style="display: none;">
                                    <label>Date et heure de livraison <span class="required">*</span></label>
                                    <div class="time-group">
                                        <input type="date" id="delivery_date" name="delivery_date" min="<?php echo date('Y-m-d'); ?>">
                                        <input type="time" id="delivery_time" name="delivery_time">
                                    </div>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-prev" onclick="prevStep(4)">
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
                                <div class="step-label">Expéditeur</div>
                            </div>
                            <div class="progress-step" data-step="2">
                                <div class="step-circle">2</div>
                                <div class="step-label">Destinataire</div>
                            </div>
                            <div class="progress-step" data-step="3">
                                <div class="step-circle">3</div>
                                <div class="step-label">Colis</div>
                            </div>
                            <div class="progress-step" data-step="4">
                                <div class="step-circle">4</div>
                                <div class="step-label">Horaire</div>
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
        // Navigation entre les étapes
        let currentStep = 1;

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
                if (!input.value && input.type !== 'radio') {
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

        // Calcul du prix selon vos critères
        function updatePrice() {
            let price = 0;
            let details = '';
            
            // Type de colis
            const typeColis = document.querySelector('input[name="type_colis"]:checked');
            if (typeColis) {
                switch(typeColis.value) {
                    case 'document': 
                        price = 1500;
                        details += 'Document: 1500 FCFA<br>';
                        break;
                    case 'nourriture': 
                        price = 1500;
                        details += 'Nourriture: 1500 FCFA<br>';
                        break;
                    case 'colis': 
                        price = 1000;
                        details += 'Colis: 1000 FCFA<br>';
                        break;
                    case 'fragile': 
                        price = 1500;
                        details += 'Fragile: 1500 FCFA<br>';
                        break;
                }
            }
            
            // Poids
            const poids = document.querySelector('select[name="poids"]');
            if (poids && poids.value) {
                switch(poids.value) {
                    case 'moyen': 
                        price += 500;
                        details += 'Poids moyen: +500 FCFA<br>';
                        break;
                    case 'lourd': 
                        price += 1000;
                        details += 'Poids lourd: +1000 FCFA<br>';
                        break;
                    case 'leger':
                        details += 'Poids léger: +0 FCFA<br>';
                        break;
                }
            }
            
            // Option fragile
            const fragile = document.querySelector('select[name="fragile"]');
            if (fragile && fragile.value === 'oui') {
                price += 300;
                details += 'Option fragile: +300 FCFA<br>';
            }
            
            // Option de livraison
            const optionLivraison = document.querySelector('input[name="option_livraison"]:checked');
            if (optionLivraison) {
                if (optionLivraison.value === 'immediate') {
                    price += 200;
                    details += 'Livraison immédiate: +200 FCFA<br>';
                } else if (optionLivraison.value === 'programmee') {
                    details += 'Livraison programmée: +0 FCFA<br>';
                }
            }
            
            // Afficher le prix
            document.getElementById('priceEstimate').textContent = price.toLocaleString('fr-FR');
            document.getElementById('priceDetails').innerHTML = details;
            
            // Gérer l'affichage des champs date/heure
            const dateTimeFields = document.getElementById('dateTimeFields');
            if (optionLivraison && optionLivraison.value === 'programmee') {
                dateTimeFields.style.display = 'block';
                // Définir la date minimale à aujourd'hui
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('delivery_date').min = today;
            } else {
                dateTimeFields.style.display = 'none';
            }
        }

        // Géolocalisation
        function getCurrentLocation(targetSelect, statusElement) {
            if (!navigator.geolocation) {
                statusElement.innerHTML = 'La géolocalisation n\'est pas supportée par votre navigateur';
                return;
            }
            
            statusElement.innerHTML = 'Détection de votre position...';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // Simuler la détection du quartier basée sur la position
                    // Dans un vrai projet, utiliser une API de géocodage
                    const simulatedQuartier = simulateQuartierDetection(position.coords.latitude, position.coords.longitude);
                    targetSelect.value = simulatedQuartier;
                    
                    statusElement.innerHTML = '✓ Position détectée: ' + getQuartierName(simulatedQuartier);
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
            // Simulation simple - dans un vrai projet, utiliser une API de géocodage
            const quartiers = [
                'plateau', 'cocody', 'yopougon', 'abobo', 
                'adjame', 'koumassi', 'marcory', 'treichville', 
                'attecoube', 'port-bouet'
            ];
            
            // Simulation basée sur les coordonnées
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

        // Gérer l'affichage des champs date/heure en fonction de l'option choisie
        document.querySelectorAll('input[name="option_livraison"]').forEach(radio => {
            radio.addEventListener('change', function() {
                updatePrice();
            });
        });

        // Initialiser le calcul du prix
        updatePrice();
    </script>
</body>
</html>