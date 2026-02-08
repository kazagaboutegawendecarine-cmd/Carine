<?php
// Inclure le fichier de vérification d'authentification
require_once 'verification_auth.php';

// Vérifier que l'utilisateur est bien un livreur
if ($type_utilisateur !== 'livreur') {
    // Si ce n'est pas un livreur, rediriger vers la page de connexion
    session_destroy();
    header('Location: connexion.php');
    exit();
}

// Connexion à la base de données (à adapter selon votre configuration)
// require_once 'config_bdd.php';

// Récupérer les livraisons en attente (exemple fictif)
// Dans une vraie application, vous récupéreriez ces données depuis la base de données
$livraisons = [
    [
        'id' => '001',
        'expediteur' => 'M. OUEDRAOGO',
        'destinataire' => 'M. KONE',
        'adresse_depart' => 'Avenue Kwame Nkrumah',
        'adresse_livraison' => 'KAMBOINSIN',
        'type_colis' => 'Documents',
        'urgence' => 'standard',
        'statut' => 'en_attente'
    ],
    [
        'id' => '002',
        'expediteur' => 'Mme SAWADOGO',
        'destinataire' => 'Mme Martine',
        'adresse_depart' => 'Zone du Bois',
        'adresse_livraison' => 'Kossodo',
        'type_colis' => 'Nourriture',
        'urgence' => 'express',
        'statut' => 'en_attente'
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Livreur - BURKINGO</title>
    <style>
   
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            color: #333;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        header h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-info span {
            font-size: 0.95rem;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(52, 73, 94, 0.3);
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(52, 73, 94, 0.4);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-section h1 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .welcome-section p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .status {
            color: #2ecc71;
            font-weight: bold;
            font-size: 1.3rem;
            margin-top: 1rem;
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(46, 204, 113, 0.1);
            border-radius: 50px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #e74c3c;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 0.95rem;
        }
   
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .feature-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        }
        
        .feature-card h3 {
            color: #e74c3c;
            margin-bottom: 1.2rem;
            padding-bottom: 0.8rem;
            border-bottom: 3px solid #fdeaea;
            font-size: 1.4rem;
        }

        .feature-card p {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
   
      
        .colis-list {
            list-style-type: none;
            margin-top: 1.5rem;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .colis-item {
            background: linear-gradient(135deg, #f9f9f9 0%, #f0f0f0 100%);
            padding: 1.2rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            border-left: 4px solid #e74c3c;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .colis-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.2);
        }

        .colis-item strong {
            color: #2c3e50;
            font-size: 1.1rem;
            display: block;
            margin-bottom: 0.5rem;
        }

        .colis-item .colis-info {
            color: #7f8c8d;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .colis-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .badge-standard {
            background: #3498db;
            color: white;
        }

        .badge-express {
            background: #f39c12;
            color: white;
        }

        .badge-urgent {
            background: #e74c3c;
            color: white;
        }
        
   
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }
        
        .btn-location {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }
        
        .btn-location:hover {
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .btn-disabled {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
            cursor: not-allowed;
            opacity: 0.7;
        }
        
        .btn-disabled:hover {
            transform: none;
            box-shadow: 0 4px 15px rgba(149, 165, 166, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #7f8c8d 0%, #6c7a7b 100%);
            box-shadow: 0 4px 15px rgba(127, 140, 141, 0.3);
        }

        .btn-secondary:hover {
            box-shadow: 0 6px 20px rgba(127, 140, 141, 0.4);
        }

        .btn-accept {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            margin-right: 0.5rem;
        }

        .btn-reject {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
        }
        
       
        .info-box {
            background: linear-gradient(135deg, #fdeaea 0%, #fcd5d5 100%);
            border-left: 4px solid #e74c3c;
            padding: 1.2rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(231, 76, 60, 0.1);
        }

        .success-box {
            background: linear-gradient(135deg, #d5f4e6 0%, #c3f0d8 100%);
            border-left: 4px solid #2ecc71;
            box-shadow: 0 2px 10px rgba(46, 204, 113, 0.1);
        }

        #localisation-info {
            background: linear-gradient(135deg, #e8f8f5 0%, #d4f1e8 100%);
            padding: 1.2rem;
            border-radius: 8px;
            margin-top: 1rem;
            border: 2px solid #2ecc71;
        }

        #localisation-info p {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        #position-text {
            color: #27ae60;
            font-weight: 600;
        }

        select {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            margin-top: 0.8rem;
            background: #fafafa;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        select:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
            background: #fff;
        }
        
        /* ===========================
           FOOTER
        =========================== */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 4rem;
        }

        footer p {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .back-section {
            text-align: center;
            margin-top: 3rem;
        }

     
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
            }

            .user-info {
                flex-direction: column;
                gap: 0.8rem;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .welcome-section h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
  
    <header>
        <h1> BURKINGO - Espace Livreur</h1>
        <div class="user-info">
            <span>Connecté: <strong><?php echo htmlspecialchars($identifiant); ?></strong> (Livreur)</span>
            <a href="deconnexion.php" class="logout-btn"> Déconnexion</a>
        </div>
    </header>
    
    <!-- ===========================
         MAIN CONTENT
    =========================== -->
    <div class="container">
        <!-- WELCOME SECTION -->
        <div class="welcome-section">
            <h1>Bienvenue dans votre espace Livreur</h1>
            <p>Gérez vos livraisons et partagez votre position en temps réel.</p>
            <p class="status">● Statut: Prêt à livrer</p>
        </div>

        <!-- STATISTICS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($livraisons); ?></div>
                <div class="stat-label">Livraisons en attente</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">En cours</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Livrées aujourd'hui</div>
            </div>
        </div>
        
        <!-- FEATURES GRID -->
        <div class="features">
            <!-- MES LIVRAISONS -->
            <div class="feature-card">
                <h3>Mes livraisons</h3>
                <p>Consultez et gérez les colis à livrer.</p>
                
                <?php if (count($livraisons) > 0): ?>
                    <ul class="colis-list">
                        <?php foreach ($livraisons as $livraison): ?>
                            <li class="colis-item" data-id="<?php echo $livraison['id']; ?>">
                                <strong> Colis #<?php echo $livraison['id']; ?></strong>
                                <div class="colis-info">
                                    <strong>Expéditeur:</strong> <?php echo htmlspecialchars($livraison['expediteur']); ?><br>
                                    <strong>Destinataire:</strong> <?php echo htmlspecialchars($livraison['destinataire']); ?><br>
                                    <strong>De:</strong> <?php echo htmlspecialchars($livraison['adresse_depart']); ?><br>
                                    <strong>Vers:</strong> <?php echo htmlspecialchars($livraison['adresse_livraison']); ?><br>
                                    <strong>Type:</strong> <?php echo htmlspecialchars($livraison['type_colis']); ?>
                                    
                                    <?php
                                    $badgeClass = 'badge-standard';
                                    if ($livraison['urgence'] === 'express') $badgeClass = 'badge-express';
                                    if ($livraison['urgence'] === 'urgent') $badgeClass = 'badge-urgent';
                                    ?>
                                    <span class="colis-badge <?php echo $badgeClass; ?>">
                                        <?php echo strtoupper($livraison['urgence']); ?>
                                    </span>
                                </div>
                                <div style="margin-top: 1rem;">
                                    <button class="btn btn-accept" onclick="accepterLivraison('<?php echo $livraison['id']; ?>')">✓ Accepter</button>
                                    <button class="btn btn-reject" onclick="refuserLivraison('<?php echo $livraison['id']; ?>')">✗ Refuser</button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="info-box">
                        Aucune livraison en attente pour le moment.
                    </div>
                <?php endif; ?>
                
                <button class="btn" onclick="actualiserLivraisons()">Actualiser la liste</button>
            </div>
            
            <!-- MA LOCALISATION -->
            <div class="feature-card">
                <h3> Ma localisation</h3>
                <p>Activez le partage de position pour le suivi des livraisons.</p>
                <div class="info-box">
                    <strong>Important:</strong> Cette fonctionnalité permet aux clients de suivre votre position en temps réel.
                </div>
                <button id="btn-localisation" class="btn btn-location"> Activer la localisation</button>
                <div id="localisation-info" style="display: none;">
                    <p><strong>Position actuelle:</strong></p>
                    <p id="position-text">En attente de localisation...</p>
                </div>
            </div>
            
            <!-- STATUT DE LIVRAISON -->
            <div class="feature-card">
                <h3>Statut de livraison</h3>
                <p>Marquez l'état d'avancement de vos livraisons.</p>
                
                <div style="margin: 1.5rem 0;">
                    <label for="statut-livraison"><strong>Statut actuel:</strong></label>
                    <select id="statut-livraison">
                        <option value="pret"> Prêt à livrer</option>
                        <option value="en_cours"> En cours de livraison</option>
                        <option value="livre">✓ Colis livré</option>
                        <option value="retard"> Retardé</option>
                    </select>
                </div>
                
                <div id="statut-message" class="success-box" style="display: none;">
                    Statut mis à jour avec succès!
                </div>
                
                <button class="btn" onclick="mettreAJourStatut()">💾 Mettre à jour le statut</button>
            </div>
        </div>
        
        <!-- BACK BUTTON -->
        <div class="back-section">
            <a href="code.php" class="btn btn-secondary">← Retour à l'accueil</a>
        </div>
    </div>
 

    <footer>
        <p>© 2026 BURKINGO - Transport et Livraison en toute confiance</p>
        <p>Espace réservé aux livreurs</p>
    </footer>


    <script>
     
        document.getElementById('btn-localisation').addEventListener('click', function() {
            const btn = this;
            const infoDiv = document.getElementById('localisation-info');
            const positionText = document.getElementById('position-text');
            
            if (!navigator.geolocation) {
                positionText.textContent = "❌ La géolocalisation n'est pas supportée par votre navigateur.";
                infoDiv.style.display = 'block';
                return;
            }
            
            btn.textContent = ' Localisation en cours...';
            btn.disabled = true;
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    positionText.innerHTML = `
                         Latitude: <strong>${lat.toFixed(6)}</strong><br>
                         Longitude: <strong>${lng.toFixed(6)}</strong><br>
                        <small>✓ Position enregistrée! Les clients peuvent vous suivre.</small>
                    `;
                    
                    infoDiv.style.display = 'block';
                    btn.textContent = '✓ Localisation activée';
                    btn.classList.remove('btn-location');
                    btn.classList.add('btn-disabled');
                    
                    // Envoyer la position au serveur
                    envoyerPositionServeur(lat, lng);
                },
                function(error) {
                    let message = "❌ ";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message += "Vous avez refusé la demande de géolocalisation.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message += "Les informations de localisation sont indisponibles.";
                            break;
                        case error.TIMEOUT:
                            message += "La demande de localisation a expiré.";
                            break;
                        default:
                            message += "Une erreur inconnue est survenue.";
                            break;
                    }
                    
                    positionText.textContent = message;
                    infoDiv.style.display = 'block';
                    btn.textContent = ' Réessayer la localisation';
                    btn.disabled = false;
                }
            );
        });

        function envoyerPositionServeur(lat, lng) {
            // À implémenter: envoi via AJAX/Fetch
            console.log("Position du livreur:", lat, lng);
            
            /* Exemple d'implémentation:
            fetch('enregistrer_position_livreur.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    latitude: lat,
                    longitude: lng,
                    livreur_id: <?php echo json_encode($identifiant); ?>
                })
            })
            .then(response => response.json())
            .then(data => console.log('Position enregistrée:', data))
            .catch(error => console.error('Erreur:', error));
            */
        }

        function mettreAJourStatut() {
            const statut = document.getElementById('statut-livraison').value;
            const messageDiv = document.getElementById('statut-message');
            
            const statusMap = {
                'pret': ' Prêt à livrer',
                'en_cours': ' En cours de livraison',
                'livre': '✓ Colis livré',
                'retard': ' Retardé'
            };
            
            console.log("Statut changé:", statusMap[statut]);
            
            // Afficher le message de confirmation
            messageDiv.style.display = 'block';
            messageDiv.textContent = `✓ Statut mis à jour: ${statusMap[statut]}`;
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 3000);
            
            // À implémenter: envoi au serveur
            /* Exemple:
            fetch('mettre_a_jour_statut.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    statut: statut,
                    livreur_id: <?php echo json_encode($identifiant); ?>
                })
            });
            */
        }

        function accepterLivraison(id) {
            if (confirm(`Voulez-vous accepter la livraison #${id} ?`)) {
                console.log(`Livraison #${id} acceptée`);
                
                // Retirer l'élément de la liste
                const element = document.querySelector(`[data-id="${id}"]`);
                if (element) {
                    element.style.background = 'linear-gradient(135deg, #d5f4e6 0%, #c3f0d8 100%)';
                    element.querySelector('.colis-info').insertAdjacentHTML('beforeend', 
                        '<br><strong style="color: #2ecc71;">✓ Acceptée</strong>'
                    );
                    
                    // Masquer les boutons
                    const buttons = element.querySelectorAll('button');
                    buttons.forEach(btn => btn.style.display = 'none');
                }
                
                alert(`✓ Livraison #${id} acceptée avec succès!`);
                
                // À implémenter: envoi au serveur
                /* Exemple:
                fetch('accepter_livraison.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        livraison_id: id,
                        livreur_id: <?php echo json_encode($identifiant); ?>
                    })
                });
                */
            }
        }

       
        function refuserLivraison(id) {
            const raison = prompt(`Pourquoi refusez-vous la livraison #${id} ?`, "Distance trop importante");
            
            if (raison !== null && raison.trim() !== '') {
                console.log(`Livraison #${id} refusée. Raison: ${raison}`);
                
                // Retirer l'élément de la liste
                const element = document.querySelector(`[data-id="${id}"]`);
                if (element) {
                    element.style.opacity = '0.5';
                    element.querySelector('.colis-info').insertAdjacentHTML('beforeend', 
                        '<br><strong style="color: #e74c3c;">✗ Refusée</strong>'
                    );
                    
                    setTimeout(() => {
                        element.remove();
                    }, 1500);
                }
                
                alert(`✓ Livraison #${id} refusée.`);
                
                // À implémenter: envoi au serveur
                /* Exemple:
                fetch('refuser_livraison.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        livraison_id: id,
                        livreur_id: <?php echo json_encode($identifiant); ?>,
                        raison: raison
                    })
                });
                */
            }
        }

        // ===========================
        // ACTUALISER LES LIVRAISONS
        // ===========================
        function actualiserLivraisons() {
            const btn = event.target;
            btn.textContent = ' Actualisation...';
            btn.disabled = true;
            
            // Simuler un délai de chargement
            setTimeout(() => {
                location.reload();
                
                // OU à implémenter: récupération via AJAX
                /* Exemple:
                fetch('get_livraisons.php')
                    .then(response => response.json())
                    .then(data => {
                        // Mettre à jour la liste
                        console.log('Livraisons actualisées:', data);
                        btn.textContent = '✓ Liste actualisée';
                        setTimeout(() => {
                            btn.textContent = ' Actualiser la liste';
                            btn.disabled = false;
                        }, 2000);
                    });
                */
            }, 1000);
        }
    </script>
</body>
</html>