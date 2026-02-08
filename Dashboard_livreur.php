<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'livreur') {
    header("Location: connexion.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Livreur - BurkinGo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }
        .header {
            background: linear-gradient(135deg, #c2500d 0%, #eba911 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            padding: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #c2500d;
            margin: 0.5rem 0;
        }
        .livraisons {
            padding: 0 2rem 2rem;
        }
        .livraison-card {
            background: white;
            margin-bottom: 1rem;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn {
            background: #eba911;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
            margin-top: 1rem;
        }
        .btn:hover {
            background: #c2500d;
        }
        .status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .status-en-cours {
            background: #fff3cd;
            color: #856404;
        }
        .status-attente {
            background: #d1ecf1;
            color: #0c5460;
        }
        .status-termine {
            background: #d4edda;
            color: #155724;
        }
        .type-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        .type-document {
            background: #e3f2fd;
            color: #1565c0;
        }
        .type-nourriture {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        .type-colis {
            background: #e8f5e9;
            color: #2e7d32;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="welcome">
            🚚 Tableau de Bord Livreur
        </div>
        <div>
            <a href="connexion.php" class="btn">Déconnexion</a>
        </div>
    </div>
    
    <div class="stats">
        <div class="stat-card">
            <h3>Livraisons aujourd'hui</h3>
            <div class="stat-number">12</div>
            <p>+3 par rapport à hier</p>
        </div>
        <div class="stat-card">
            <h3>Revenu aujourd'hui</h3>
            <div class="stat-number" style="color: #28a745;">28,500 FCFA</div>
            <p>Moyenne: 2,375 FCFA/livraison</p>
        </div>
        <div class="stat-card">
            <h3>Distance parcourue</h3>
            <div class="stat-number" style="color: #17a2b8;">65 km</div>
            <p>Temps moyen: 25 min/livraison</p>
        </div>
        <div class="stat-card">
            <h3>Satisfaction client</h3>
            <div class="stat-number" style="color: #ffc107;">4.9 ★</div>
            <p>Basé sur 22 évaluations</p>
        </div>
    </div>
    
    <div class="livraisons">
        <h2 style="padding: 0 2rem;">Livraisons en cours</h2>
        <div class="livraison-card">
            <h3>Livraison #178 - <span class="status status-en-cours">En cours</span></h3>
            <p><span class="type-badge type-document">📄 Document</span></p>
            <p><strong>Client:</strong> Traoré Aminata</p>
            <p><strong>Trajet:</strong> Plateau → Cocody</p>
            <p><strong>Distance:</strong> 7.8 km</p>
            <p><strong>Prix:</strong> <span style="color: #28a745; font-weight: bold;">3,900 FCFA</span></p>
            <p><strong>Heure de départ:</strong> 14:45</p>
            <button class="btn">Livrer le colis</button>
        </div>
        
        <div class="livraison-card">
            <h3>Livraison #179 - <span class="status status-attente">En attente</span></h3>
            <p><span class="type-badge type-nourriture">🍔 Nourriture</span></p>
            <p><strong>Client:</strong> Bamba Karim</p>
            <p><strong>Trajet:</strong> Yopougon → Abobo</p>
            <p><strong>Distance estimée:</strong> 9.5 km</p>
            <p><strong>Prix estimé:</strong> <span style="color: #28a745; font-weight: bold;">4,750 FCFA</span></p>
            <p><strong>Heure demandée:</strong> 15:30</p>
            <button class="btn">Prendre en charge</button>
        </div>
        
        <h2 style="padding: 0 2rem; margin-top: 2rem;">Livraisons récentes</h2>
        <div class="livraison-card">
            <h3>Livraison #177 - <span class="status status-termine">Terminée</span></h3>
            <p><span class="type-badge type-colis">📦 Colis</span></p>
            <p><strong>Client:</strong> Ouedraogo Jean</p>
            <p><strong>Trajet:</strong> Marcory → Treichville</p>
            <p><strong>Distance:</strong> 5.5 km</p>
            <p><strong>Prix:</strong> 2,750 FCFA</p>
            <p><strong>Note:</strong> 5 ★</p>
        </div>
    </div>
    
    <script>
        console.log("Vous êtes connecté en tant que livreur !");
        console.log("Cette page est un exemple. Dans la version réelle, les données viendront d'une base de données.");
    </script>
</body>
</html>