<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Management Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        
        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
        
        .card h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.5em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .status-badge.online {
            background: #4CAF50;
            color: white;
        }
        
        .status-badge.offline {
            background: #f44336;
            color: white;
        }
        
        .status-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .status-info p {
            margin: 8px 0;
            color: #333;
        }
        
        .status-info strong {
            color: #667eea;
        }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        label {
            font-weight: bold;
            color: #333;
            font-size: 0.95em;
        }
        
        input[type="text"],
        textarea {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }
        
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        button {
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.1s ease;
        }
        
        button:hover {
            background: #5568d3;
            transform: scale(1.02);
        }
        
        button:active {
            transform: scale(0.98);
        }
        
        .items-container {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .item {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
            transition: background 0.3s ease;
        }
        
        .item:hover {
            background: #f0f0f0;
        }
        
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 8px;
        }
        
        .item-name {
            font-weight: bold;
            color: #333;
            font-size: 1.05em;
            flex: 1;
        }
        
        .item-id {
            background: #667eea;
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 0.85em;
            font-weight: bold;
        }
        
        .item-description {
            color: #666;
            font-size: 0.95em;
            margin-bottom: 5px;
        }
        
        .item-date {
            color: #999;
            font-size: 0.85em;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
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
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .loading {
            text-align: center;
            color: #667eea;
            font-style: italic;
        }
        
        .no-items {
            text-align: center;
            color: #999;
            padding: 30px;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .metrics {
                grid-template-columns: 1fr;
            }
        }
        
        .metric {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        
        .metric-value {
            font-size: 2em;
            font-weight: bold;
        }
        
        .metric-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🚀 API Management Dashboard</h1>
            <p>Gestion centralisée des données via l'API</p>
        </header>
        
        <div class="content">
            <!-- Section Status -->
            <div class="card">
                <h2>📊 État de l'API</h2>
                
                <?php
                $status = call_api('/status');
                
                if ($status['success']) {
                    $data = $status['data'];
                    $db_status = $data['database'] === 'connected' ? 'online' : 'offline';
                    $db_text = $data['database'] === 'connected' ? 'Connectée' : 'Déconnectée';
                    ?>
                    <div class="status-badge online">✓ API Active</div>
                    
                    <div class="status-info">
                        <p><strong>Statut :</strong> <?php echo ucfirst($data['status']); ?></p>
                        <p><strong>Message :</strong> <?php echo htmlspecialchars($data['message']); ?></p>
                        <p><strong>Base de données :</strong> 
                            <span class="status-badge <?php echo $db_status; ?>">
                                <?php echo $db_text; ?>
                            </span>
                        </p>
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="status-badge offline">✗ API Indisponible</div>
                    <div class="message error">
                        <strong>Erreur :</strong> Impossible de se connecter à l'API<br>
                        URL : <?php echo htmlspecialchars(API_URL); ?>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <!-- Section Ajouter un élément -->
            <div class="card">
                <h2>➕ Ajouter un élément</h2>
                
                <?php
                $message = '';
                
                // Traiter la soumission du formulaire
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $name = $_POST['name'] ?? '';
                    $description = $_POST['description'] ?? '';
                    
                    if (empty($name)) {
                        $message = '<div class="message error">Le nom est obligatoire</div>';
                    } else {
                        $result = add_item($name, $description);
                        
                        if ($result['success']) {
                            $message = '<div class="message success">✓ Élément ajouté avec succès (ID: ' . htmlspecialchars($result['data']['id'] ?? 'N/A') . ')</div>';
                        } else {
                            $message = '<div class="message error">✗ Erreur : ' . htmlspecialchars($result['error'] ?? 'Erreur inconnue') . '</div>';
                        }
                    }
                }
                
                if ($message) {
                    echo $message;
                }
                ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Nom *</label>
                        <input type="text" id="name" name="name" placeholder="Entrez le nom..." required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Entrez une description (optionnel)..."></textarea>
                    </div>
                    
                    <button type="submit">Ajouter l'élément</button>
                </form>
            </div>
            
            <!-- Section Items -->
            <div class="card full-width">
                <h2>📋 Liste des éléments</h2>
                
                <?php
                $items = call_api('/items');
                
                if ($items['success']) {
                    $items_list = $items['data']['items'] ?? [];
                    $count = count($items_list);
                    
                    // Afficher les métriques
                    ?>
                    <div class="metrics">
                        <div class="metric">
                            <div class="metric-value"><?php echo $count; ?></div>
                            <div class="metric-label">Éléments totaux</div>
                        </div>
                        <div class="metric">
                            <div class="metric-value"><?php echo $status['data']['database'] ?? 'N/A'; ?></div>
                            <div class="metric-label">État DB</div>
                        </div>
                        <div class="metric">
                            <div class="metric-value">✓</div>
                            <div class="metric-label">API Opérationnelle</div>
                        </div>
                    </div>
                    
                    <?php
                    if ($count > 0) {
                        ?>
                        <div class="items-container">
                            <?php
                            foreach ($items_list as $item) {
                                $created_at = isset($item['created_at']) 
                                    ? date('d/m/Y H:i', strtotime($item['created_at']))
                                    : 'N/A';
                                ?>
                                <div class="item">
                                    <div class="item-header">
                                        <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                        <span class="item-id">ID: <?php echo htmlspecialchars($item['id']); ?></span>
                                    </div>
                                    
                                    <?php if (!empty($item['description'])): ?>
                                        <div class="item-description">
                                            <?php echo htmlspecialchars($item['description']); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="item-date">📅 <?php echo $created_at; ?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="no-items">
                            <p>Aucun élément pour le moment. Créez-en un avec le formulaire ci-dessus!</p>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="message error">
                        <strong>Erreur :</strong> Impossible de récupérer les éléments
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        
        <!-- Footer -->
        <footer style="text-align: center; color: white; margin-top: 40px; opacity: 0.8;">
            <p>🐳 Application conteneurisée avec Docker | Frontend: PHP Apache | Backend: Python Flask</p>
        </footer>
    </div>
</body>
</html>
