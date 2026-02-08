<?php
session_start();

// Vérifier la connexion
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'taximan') {
    header('Location: connexion.php');
    exit();
}

$taximan_nom = $_SESSION['user_nom'] ?? 'Taximan';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Taximan - BurkinGo</title>
    <style>
        /* Variables */
        :root {
            --color-primary: #1a1a1a;
            --color-secondary: #2d2d2d;
            --color-accent: #c2500d;
            --color-accent-light: #eba911;
            --color-bg: #ffffff;
            --color-bg-light: #f8f9fa;
            --color-bg-sidebar: #1a1a1a;
            --color-text: #333333;
            --color-text-light: #666666;
            --color-text-white: #ffffff;
            --color-border: #e0e0e0;
            --color-success: #28a745;
            --color-warning: #ffc107;
            --color-info: #17a2b8;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 8px rgba(0,0,0,0.1);
            --shadow-lg: 0 8px 16px rgba(0,0,0,0.1);
            --border-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--color-bg-light);
            color: var(--color-text);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--color-bg-sidebar);
            color: var(--color-text-white);
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }

        .logo h2 {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo .accent {
            color: var(--color-accent-light);
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--color-text-white);
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            border-left: 4px solid var(--color-accent-light);
        }

        .nav-icon {
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        .user-info {
            padding: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
        }

        .user-name {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .user-role {
            color: var(--color-accent-light);
            font-size: 0.9rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
        }

        /* Header */
        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--color-border);
        }

        .header-title h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .status-badge {
            background-color: var(--color-success);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-logout {
            background-color: var(--color-accent);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn-logout:hover {
            background-color: var(--color-accent-light);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: var(--color-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 0.9rem;
            color: var(--color-text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            font-size: 1.5rem;
            color: var(--color-accent);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-change {
            font-size: 0.9rem;
            color: var(--color-success);
        }

        /* Courses Section */
        .section {
            background-color: var(--color-bg);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-sm);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--color-border);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .btn-view-all {
            background-color: transparent;
            color: var(--color-accent);
            border: 1px solid var(--color-accent);
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-view-all:hover {
            background-color: var(--color-accent);
            color: white;
        }

        /* Table */
        .courses-table {
            width: 100%;
            border-collapse: collapse;
        }

        .courses-table th {
            text-align: left;
            padding: 1rem;
            font-weight: 600;
            color: var(--color-text-light);
            border-bottom: 1px solid var(--color-border);
        }

        .courses-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--color-border);
        }

        .course-id {
            font-weight: 600;
            color: var(--color-accent);
        }

        .course-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-active {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--color-success);
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--color-warning);
        }

        .status-completed {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--color-info);
        }

        .btn-action {
            background-color: var(--color-accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .btn-action:hover {
            background-color: var(--color-accent-light);
        }

        /* Map Section */
        .map-container {
            height: 300px;
            background-color: var(--color-bg-light);
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
        }

        .map-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }

        /* Recent Activity */
        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem 0;
            border-bottom: 1px solid var(--color-border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background-color: var(--color-bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
            color: var(--color-accent);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            color: var(--color-text-light);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                padding: 1rem;
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h2>BURKINGO <span class="accent">TAXI</span></h2>
        </div>
        
        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <span class="nav-icon">📊</span>
                        Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🚕</span>
                        Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">💰</span>
                        Revenus
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⭐</span>
                        Évaluations
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⚙️</span>
                        Paramètres
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🆘</span>
                        Support
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="user-info">
            <div class="user-name"><?php echo htmlspecialchars($taximan_nom); ?></div>
            <div class="user-role">Taximan Professionnel</div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="main-header">
            <div class="header-title">
                <h1>Tableau de bord</h1>
                <p>Bon retour, <?php echo htmlspecialchars($taximan_nom); ?> !</p>
            </div>
            <div class="header-actions">
                <span class="status-badge">En ligne</span>
                <button class="btn-logout" onclick="window.location.href='connexion.php?logout=true'">
                    Déconnexion
                </button>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Courses aujourd'hui</div>
                    <div class="stat-icon">🚕</div>
                </div>
                <div class="stat-value">8</div>
                <div class="stat-change">+2 depuis hier</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Revenu aujourd'hui</div>
                    <div class="stat-icon">💰</div>
                </div>
                <div class="stat-value">42,500 FCFA</div>
                <div class="stat-change">+15%</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Distance parcourue</div>
                    <div class="stat-icon">📏</div>
                </div>
                <div class="stat-value">85 km</div>
                <div class="stat-change">Optimisé 12%</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Note moyenne</div>
                    <div class="stat-icon">⭐</div>
                </div>
                <div class="stat-value">4.8</div>
                <div class="stat-change">15 évaluations</div>
            </div>
        </div>

        <!-- Courses Actives -->
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Courses en cours</h2>
                <button class="btn-view-all">Voir toutes</button>
            </div>
            
            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Client</th>
                        <th>Trajet</th>
                        <th>Distance</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="course-id">#245</span></td>
                        <td>Ouedraogo Jean</td>
                        <td>Plateau → Cocody</td>
                        <td>8.5 km</td>
                        <td>4,250 FCFA</td>
                        <td><span class="course-status status-active">En cours</span></td>
                        <td><button class="btn-action">Terminer</button></td>
                    </tr>
                    <tr>
                        <td><span class="course-id">#246</span></td>
                        <td>Sawadogo Marie</td>
                        <td>Yopougon → Abobo</td>
                        <td>12 km</td>
                        <td>6,000 FCFA</td>
                        <td><span class="course-status status-pending">En attente</span></td>
                        <td><button class="btn-action">Accepter</button></td>
                    </tr>
                    <tr>
                        <td><span class="course-id">#247</span></td>
                        <td>Diallo Issa</td>
                        <td>Marcory → Treichville</td>
                        <td>6.2 km</td>
                        <td>3,100 FCFA</td>
                        <td><span class="course-status status-pending">En attente</span></td>
                        <td><button class="btn-action">Accepter</button></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Map and Activity -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Map -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Position actuelle</h2>
                </div>
                <div class="map-container">
                    <div class="map-placeholder">
                        Carte interactive de position
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="section">
                <div class="section-header">
                    <h2 class="section-title">Activité récente</h2>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon">✓</div>
                        <div class="activity-content">
                            <div class="activity-title">Course #244 terminée</div>
                            <div class="activity-time">Il y a 30 minutes</div>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">💰</div>
                        <div class="activity-content">
                            <div class="activity-title">Paiement reçu: 3,800 FCFA</div>
                            <div class="activity-time">Il y a 1 heure</div>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">⭐</div>
                        <div class="activity-content">
                            <div class="activity-title">Nouvelle évaluation: 5 étoiles</div>
                            <div class="activity-time">Il y a 2 heures</div>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">📱</div>
                        <div class="activity-content">
                            <div class="activity-title">Application mise à jour</div>
                            <div class="activity-time">Aujourd'hui, 08:00</div>
                        </div>
                    </li>
                </ul>
            </section>
        </div>

        <!-- Completed Courses -->
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Courses récentes terminées</h2>
                <button class="btn-view-all">Historique complet</button>
            </div>
            
            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Client</th>
                        <th>Date/Heure</th>
                        <th>Distance</th>
                        <th>Montant</th>
                        <th>Évaluation</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="course-id">#244</span></td>
                        <td>Diallo Issa</td>
                        <td>Aujourd'hui, 14:30</td>
                        <td>6.2 km</td>
                        <td>3,100 FCFA</td>
                        <td>⭐ 5.0</td>
                    </tr>
                    <tr>
                        <td><span class="course-id">#243</span></td>
                        <td>Traoré Aminata</td>
                        <td>Aujourd'hui, 13:15</td>
                        <td>5.8 km</td>
                        <td>2,900 FCFA</td>
                        <td>⭐ 4.5</td>
                    </tr>
                    <tr>
                        <td><span class="course-id">#242</span></td>
                        <td>Bamba Karim</td>
                        <td>Aujourd'hui, 11:45</td>
                        <td>9.2 km</td>
                        <td>4,600 FCFA</td>
                        <td>⭐ 5.0</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>

    <script>
        // JavaScript pour les interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Mettre à jour l'heure
            function updateTime() {
                const now = new Date();
                const timeElement = document.querySelector('.main-header p');
                if (timeElement) {
                    const hours = now.getHours().toString().padStart(2, '0');
                    const minutes = now.getMinutes().toString().padStart(2, '0');
                    timeElement.innerHTML = `Bon retour, <?php echo htmlspecialchars($taximan_nom); ?> ! <small>(${hours}:${minutes})</small>`;
                }
            }
            
            updateTime();
            setInterval(updateTime, 60000); // Mise à jour chaque minute
            
            // Gestion des boutons d'action
            document.querySelectorAll('.btn-action').forEach(button => {
                button.addEventListener('click', function() {
                    const courseId = this.closest('tr').querySelector('.course-id').textContent;
                    const action = this.textContent;
                    
                    if (action === 'Terminer') {
                        if (confirm(`Terminer la course ${courseId} ?`)) {
                            this.textContent = 'Terminé';
                            this.disabled = true;
                            this.style.backgroundColor = '#28a745';
                            
                            // Simuler mise à jour du statut
                            const statusElement = this.closest('tr').querySelector('.course-status');
                            statusElement.textContent = 'Terminé';
                            statusElement.className = 'course-status status-completed';
                        }
                    } else if (action === 'Accepter') {
                        if (confirm(`Accepter la course ${courseId} ?`)) {
                            this.textContent = 'En cours';
                            this.disabled = true;
                            this.style.backgroundColor = '#17a2b8';
                            
                            // Simuler mise à jour du statut
                            const statusElement = this.closest('tr').querySelector('.course-status');
                            statusElement.textContent = 'En cours';
                            statusElement.className = 'course-status status-active';
                        }
                    }
                });
            });
            
            // Gestion du bouton de déconnexion
            const logoutButton = document.querySelector('.btn-logout');
            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm('Voulez-vous vraiment vous déconnecter ?')) {
                        window.location.href = 'connexion.php?logout=true';
                    }
                });
            }
            
            // Animation des cartes de statistiques
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = 'var(--shadow-md)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-sm)';
                });
            });
        });
    </script>
</body>
</html>