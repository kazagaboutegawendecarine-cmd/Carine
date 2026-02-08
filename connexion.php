<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Données de test
$users_test = [
    'taximan' => [
        ['email' => 'taxi@burkingo.bf', 'password' => 'taxi123', 'nom' => 'Kader Ouedraogo'],
        ['phone' => '+22670123456', 'password' => 'taxi456', 'nom' => 'Jean Traoré']
    ],
    'livreur' => [
        ['email' => 'livreur@burkingo.bf', 'password' => 'livreur123', 'nom' => 'Amadou Diallo'],
        ['phone' => '+22670112233', 'password' => 'livreur456', 'nom' => 'Fatou Bamba']
    ]
];

$error_message = '';
$remembered_identifiant = '';
$remembered_role = 'taximan';
$remember_checked = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'taximan';
    $remember_me = isset($_POST['remember_me']);

    if (empty($identifiant) || empty($password)) {
        $error_message = 'Veuillez remplir tous les champs';
    } else {
        $user_found = false;
        $user_name = '';

        foreach ($users_test[$role] as $user) {
            if (
                ($user['email'] === $identifiant || (isset($user['phone']) && $user['phone'] === $identifiant))
                && $user['password'] === $password
            ) {
                $user_found = true;
                $user_name = $user['nom'];
                break;
            }
        }

        if ($user_found) {
            $_SESSION['user_type'] = $role;   // ✅ UN SEUL NOM DE SESSION
            $_SESSION['user_nom'] = $user_name;
            $_SESSION['login_time'] = time();

            if ($remember_me) {
                setcookie('burkingo_remember', json_encode([
                    'identifiant' => $identifiant,
                    'role' => $role
                ]), time() + (30 * 24 * 60 * 60), '/');
            }

            if ($role === 'taximan') {
                header('Location: Dashboard_taximan.php');
                exit();
            } else {
                header('Location: Dashboard_livreur.php');
                exit();
            }

        } else {
            $error_message = 'Identifiant ou mot de passe incorrect';
        }
    }
}

if (isset($_COOKIE['burkingo_remember'])) {
    $cookie_data = json_decode($_COOKIE['burkingo_remember'], true);
    if ($cookie_data) {
        $remembered_identifiant = $cookie_data['identifiant'] ?? '';
        $remembered_role = $cookie_data['role'] ?? 'taximan';
        $remember_checked = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Partenaires - BurkinGo</title>
    <style>
        /* ==================== */
        /* VARIABLES & RESET    */
        /* ==================== */

        :root {
            /* Couleurs principales */
            --color-primary: #1a1a1a;
            --color-secondary: #2d2d2d;
            --color-accent: #ff6b35;
            --color-accent-light: #eba911;
            --color-text: #333333;
            --color-text-light: #666666;
            --color-bg: #ffffff;
            --color-bg-light: #f8f9fa;
            --color-bg-dark: #f0f2f5;
            --color-border: #e0e0e0;
            --color-success: #28a745;
            --color-error: #dc3545;
            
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
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15);
            
            /* Bordures */
            --border-radius-sm: 8px;
            --border-radius-md: 12px;
            --border-radius-lg: 16px;
            --border-radius-xl: 24px;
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
            background-color: var(--color-bg-dark);
            min-height: 100vh;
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

        /* Header */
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

        /* Main Content */
        .main-content {
            padding-top: 100px;
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 20px 60px;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        /* Alert Messages */
        .alert {
            padding: var(--spacing-md);
            border-radius: var(--border-radius-md);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: var(--color-success);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: var(--color-error);
        }

        /* Login Card */
        .login-card {
            background: var(--color-bg);
            border-radius: var(--border-radius-xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            margin-bottom: var(--spacing-lg);
        }

        .login-header {
            background: linear-gradient(135deg, #c2500d 0%, #eba911 100%);
            color: white;
            padding: var(--spacing-xl);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.1;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--spacing-md);
            font-size: 2.5rem;
        }

        .login-header h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: var(--spacing-xs);
        }

        .login-header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .login-body {
            padding: var(--spacing-xl);
        }

        /* Role Selection */
        .role-selection {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-lg);
        }

        .role-card {
            position: relative;
            cursor: pointer;
            border: 2px solid var(--color-border);
            border-radius: var(--border-radius-md);
            padding: var(--spacing-md);
            text-align: center;
            transition: all var(--transition-medium);
            background: var(--color-bg-light);
        }

        .role-card input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-card .role-icon {
            font-size: 2rem;
            margin-bottom: var(--spacing-xs);
            color: var(--color-text-light);
            transition: color var(--transition-medium);
        }

        .role-card .role-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--color-text);
            transition: color var(--transition-medium);
        }

        .role-card .role-desc {
            font-size: 0.9rem;
            color: var(--color-text-light);
            margin-top: var(--spacing-xs);
        }

        .role-card:hover {
            border-color: var(--color-accent-light);
            transform: translateY(-2px);
        }

        .role-card.selected {
            border-color: var(--color-accent);
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.05), rgba(235, 169, 17, 0.05));
            box-shadow: var(--shadow-md);
        }

        .role-card.selected .role-icon {
            color: var(--color-accent);
        }

        .role-card.selected .role-name {
            color: var(--color-accent);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: var(--spacing-md);
        }

        .form-label {
            display: block;
            margin-bottom: var(--spacing-xs);
            font-weight: 600;
            color: var(--color-text);
            font-size: 0.95rem;
        }

        .required {
            color: var(--color-error);
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid var(--color-border);
            border-radius: var(--border-radius-md);
            font-size: 1rem;
            font-family: var(--font-primary);
            transition: all var(--transition-medium);
            background: var(--color-bg);
            color: var(--color-text);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        .form-input.error {
            border-color: var(--color-error);
        }

        /* Password Input */
        .password-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--color-text-light);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.5rem;
            transition: color var(--transition-fast);
        }

        .password-toggle:hover {
            color: var(--color-accent);
        }

        /* Remember Me */
        .remember-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: var(--spacing-md);
        }

        .remember-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--color-accent);
        }

        .remember-group label {
            font-size: 0.95rem;
            color: var(--color-text);
            cursor: pointer;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 1.25rem;
            background: linear-gradient(135deg, #c2500d 0%, #eba911 100%);
            color: white;
            border: none;
            border-radius: var(--border-radius-md);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-medium);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--spacing-xs);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Links Section */
        .links-section {
            text-align: center;
            margin-top: var(--spacing-lg);
            padding-top: var(--spacing-md);
            border-top: 1px solid var(--color-border);
        }

        .link {
            color: var(--color-accent);
            font-weight: 500;
            transition: color var(--transition-fast);
            display: inline-block;
            margin: 0 var(--spacing-xs);
        }

        .link:hover {
            color: var(--color-accent-light);
        }

        /* Footer */
        .login-footer {
            text-align: center;
            color: var(--color-text-light);
            font-size: 0.9rem;
            padding: var(--spacing-md) 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                padding: 1rem;
            }
            
            .main-nav {
                display: none;
            }
            
            .menu-toggle {
                display: flex;
            }
            
            .role-selection {
                grid-template-columns: 1fr;
            }
            
            .login-header {
                padding: var(--spacing-lg);
            }
            
            .login-header h2 {
                font-size: 1.75rem;
            }
            
            .login-body {
                padding: var(--spacing-lg);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                max-width: 100%;
            }
            
            .login-header {
                padding: var(--spacing-md);
            }
            
            .login-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
            
            .login-body {
                padding: var(--spacing-md);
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
                <a href="taxi.php" class="nav-link">Commander un taxi</a>
                <a href="Livraison.php" class="nav-link">Faire une livraison</a>
                <a href="connexion.php" class="nav-link nav-cta active">Espace Partenaire</a>
            </nav>

            <!-- Menu burger pour mobile -->
            <button class="menu-toggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="login-container">
                <!-- Alert Messages PHP (uniquement pour les erreurs) -->
                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        ❌ <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Login Card -->
                <div class="login-card">
                    <!-- Login Header -->
                    <div class="login-header">
                        <div class="login-icon">
                            🔑
                        </div>
                        <h2>Espace Partenaire</h2>
                        <p>Connectez-vous à votre espace professionnel</p>
                    </div>
                    
                    <!-- Login Form avec le login-body à l'intérieur -->
                    <form method="POST" action="" id="loginForm">
                        <!-- Login Body à l'intérieur du formulaire -->
                        <div class="login-body">
                            <!-- Role Selection -->
                            <div class="role-selection">
                                <label class="role-card <?php echo ($remembered_role === 'taximan') ? 'selected' : ''; ?>" id="roleTaximan">
                                    <input type="radio" name="role" value="taximan" 
                                           <?php echo ($remembered_role === 'taximan') ? 'checked' : ''; ?>>
                                    <div class="role-content">
                                        <div class="role-icon">🚖</div>
                                        <div class="role-name">Taximan</div>
                                        <div class="role-desc">Conducteur professionnel</div>
                                    </div>
                                </label>
                                
                                <label class="role-card <?php echo ($remembered_role === 'livreur') ? 'selected' : ''; ?>" id="roleLivreur">
                                    <input type="radio" name="role" value="livreur" 
                                           <?php echo ($remembered_role === 'livreur') ? 'checked' : ''; ?>>
                                    <div class="role-content">
                                        <div class="role-icon">🚚</div>
                                        <div class="role-name">Livreur</div>
                                        <div class="role-desc">Service de livraison</div>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Email/Phone Field -->
                            <div class="form-group">
                                <label for="identifiant" class="form-label">
                                    Email ou Téléphone <span class="required">*</span>
                                </label>
                                <input type="text" 
                                       id="identifiant" 
                                       name="identifiant" 
                                       class="form-input" 
                                       placeholder="exemple@email.com ou +226 70 12 34 56" 
                                       value="<?php echo htmlspecialchars($remembered_identifiant); ?>"
                                       required>
                            </div>
                            
                            <!-- Password Field -->
                            <div class="form-group">
                                <label for="password" class="form-label">
                                    Mot de passe <span class="required">*</span>
                                </label>
                                <div class="password-group">
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           class="form-input" 
                                           placeholder="Votre mot de passe" 
                                           required>
                                    <button type="button" class="password-toggle" id="togglePassword">
                                        👁️
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Remember Me -->
                            <div class="remember-group">
                                <input type="checkbox" id="remember_me" name="remember_me" 
                                       <?php echo $remember_checked ? 'checked' : ''; ?>>
                                <label for="remember_me">Se souvenir de moi</label>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="submit-btn" id="submitBtn">
                                Se connecter
                            </button>
                            
                            <!-- Links Section -->
                            <div class="links-section">
                                <a href="#" class="link">Mot de passe oublié ?</a>
                                <span>•</span>
                                <a href="#" class="link">Nouveau partenaire ?</a>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Info Cards -->
                <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
                    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-md);">
                        <h3 style="color: #c2500d; margin-bottom: 0.5rem; font-size: 1.1rem;">📱 Application Mobile</h3>
                        <p style="color: #666; font-size: 0.9rem;">Téléchargez notre app pour gérer vos courses en temps réel</p>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-md);">
                        <h3 style="color: #c2500d; margin-bottom: 0.5rem; font-size: 1.1rem;">💰 Paiements Sécurisés</h3>
                        <p style="color: #666; font-size: 0.9rem;">Recevez vos paiements directement sur votre compte</p>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow-md);">
                        <h3 style="color: #c2500d; margin-bottom: 0.5rem; font-size: 1.1rem;">📊 Statistiques</h3>
                        <p style="color: #666; font-size: 0.9rem;">Suivez vos performances et revenus en temps réel</p>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="login-footer">
                    <p>© 2026 BurkinGo - Tous droits réservés. <a href="#" class="link">Politique de confidentialité</a></p>
                </div>
            </div>
        </div>
    </main>

    <script>
        // JavaScript simple pour améliorer l'expérience utilisateur
        
        // Toggle Password Visibility
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.textContent = type === 'password' ? '👁️' : '🙈';
            });
        }
        
        // Role Selection
        const roleCards = document.querySelectorAll('.role-card');
        roleCards.forEach(card => {
            card.addEventListener('click', function() {
                // Retirer la sélection de toutes les cartes
                roleCards.forEach(c => {
                    c.classList.remove('selected');
                    c.querySelector('input[type="radio"]').checked = false;
                });
                
                // Ajouter la sélection à la carte cliquée
                this.classList.add('selected');
                const radioInput = this.querySelector('input[type="radio"]');
                if (radioInput) {
                    radioInput.checked = true;
                }
            });
        });
        
        // Validation simple du formulaire
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                const identifiant = document.getElementById('identifiant').value.trim();
                const password = document.getElementById('password').value;
                
                // Validation basique
                if (!identifiant) {
                    alert('Veuillez entrer votre email ou numéro de téléphone');
                    e.preventDefault();
                    return false;
                }
                
                if (!password) {
                    alert('Veuillez entrer votre mot de passe');
                    e.preventDefault();
                    return false;
                }
                
                return true;
            });
        }
        
        // Gestion des cookies "Se souvenir de moi"
        const rememberCheckbox = document.getElementById('remember_me');
        const identifiantField = document.getElementById('identifiant');
        const roleRadios = document.querySelectorAll('input[name="role"]');
        
        if (rememberCheckbox && identifiantField) {
            // Sauvegarder les données dans les cookies lors de la soumission
            loginForm.addEventListener('submit', function() {
                if (rememberCheckbox.checked) {
                    const identifiant = identifiantField.value;
                    let selectedRole = 'taximan';
                    
                    roleRadios.forEach(radio => {
                        if (radio.checked) {
                            selectedRole = radio.value;
                        }
                    });
                    
                    // Créer un cookie
                    document.cookie = `burkingo_remember=${JSON.stringify({
                        identifiant: identifiant,
                        role: selectedRole
                    })}; max-age=${30 * 24 * 60 * 60}; path=/`;
                }
            });
        }
        
        // Test des identifiants (pour faciliter les tests)
        console.log("=== IDENTIFIANTS DE TEST ===");
        console.log("TAXIMAN:");
        console.log("Email: taxi@burkingo.bf | Mot de passe: taxi123");
        console.log("Téléphone: +22670123456 | Mot de passe: taxi456");
        console.log("");
        console.log("LIVREUR:");
        console.log("Email: livreur@burkingo.bf | Mot de passe: livreur123");
        console.log("Téléphone: +22670112233 | Mot de passe: livreur456");
        console.log("==========================");
        
        // Fonction pour tester rapidement (dans la console)
        window.testLogin = function(role, type) {
            const testData = {
                taximan: {
                    email: { identifiant: 'taxi@burkingo.bf', password: 'taxi123' },
                    phone: { identifiant: '+22670123456', password: 'taxi456' }
                },
                livreur: {
                    email: { identifiant: 'livreur@burkingo.bf', password: 'livreur123' },
                    phone: { identifiant: '+22670112233', password: 'livreur456' }
                }
            };
            
            const data = testData[role][type];
            if (data) {
                document.getElementById('identifiant').value = data.identifiant;
                document.getElementById('password').value = data.password;
                
                // Sélectionner le bon rôle
                document.querySelectorAll('.role-card').forEach(card => {
                    card.classList.remove('selected');
                });
                document.getElementById(`role${role.charAt(0).toUpperCase() + role.slice(1)}`).classList.add('selected');
                document.querySelector(`input[name="role"][value="${role}"]`).checked = true;
                
                console.log(`Formulaire pré-rempli pour ${role} (${type})`);
            }
        };
    </script>
</body>
</html>