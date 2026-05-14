<?php
session_start();
require_once '../config/db.php';

// Vérification d'accès admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

// Récupérer les sujets non validés
$stmt_sujets = $pdo->query("
    SELECT f.id, f.titre, f.contenu, f.date_post, f.categorie, u.nom, u.prenom
    FROM forum_posts f
    JOIN users u ON f.auteur_id = u.id
    WHERE f.valide = 0
    ORDER BY f.date_post ASC
");

// Récupérer les réponses non validées
$stmt_reponses = $pdo->query("
    SELECT r.id, r.contenu, r.date_post, r.post_id, u.nom, u.prenom, f.titre as post_titre
    FROM forum_reponses r
    JOIN users u ON r.auteur_id = u.id
    JOIN forum_posts f ON r.post_id = f.id
    WHERE r.valide = 0
    ORDER BY r.date_post ASC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Forum - Admin ENSA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2c3e50;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --error: #e74c3c;
            --warning: #f39c12;
            --gray: #95a5a6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--secondary);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar corrigée */
        .admin-sidebar {
            width: 250px;
            background: var(--secondary);
            color: white;
            padding: 1.5rem 1rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            transition: transform 0.3s ease;
        }
        
        .admin-brand {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .admin-brand i {
            font-size: 1.8rem;
            margin-right: 0.8rem;
            color: var(--primary);
        }
        
        .admin-brand h1 {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding: 0.8rem;
            background: rgba(0,0,0,0.1);
            border-radius: 6px;
            font-size: 0.9rem;
        }
        
        .admin-user i {
            font-size: 1.2rem;
            margin-right: 0.8rem;
            color: var(--light);
        }
        
        .admin-menu {
            list-style: none;
        }
        
        .admin-menu li {
            margin-bottom: 0.5rem;
        }
        
        .admin-menu a {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            color: var(--light);
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .admin-menu a:hover, .admin-menu a.active {
            background: var(--primary);
            color: white;
        }
        
        .admin-menu a i {
            margin-right: 0.8rem;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }
        
        /* Menu burger pour mobile */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.5rem;
            z-index: 1000;
            cursor: pointer;
        }
        
        /* Contenu principal (identique à avant) */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .back-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .back-link i {
            margin-right: 0.5rem;
        }
        
        /* Sections de modération */
        .moderation-section {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: var(--secondary);
            display: flex;
            align-items: center;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary);
        }
        
        .section-title i {
            margin-right: 0.8rem;
        }
        
        /* Liste des messages */
        .message-list {
            list-style: none;
        }
        
        .message-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }
        
        .message-item:hover {
            background-color: #f9f9f9;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .message-title {
            font-weight: 500;
            color: var(--secondary);
        }
        
        .message-meta {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }
        
        .message-content {
            color: #555;
            margin: 1rem 0;
            padding: 1rem;
            background-color: #f5f5f5;
            border-radius: 6px;
            border-left: 3px solid var(--primary);
        }
        
        .message-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }
        
        .btn {
            padding: 0.5rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            border: none;
            cursor: pointer;
        }
        
        .btn i {
            margin-right: 0.5rem;
        }
        
        .btn-validate {
            background-color: var(--success);
            color: white;
        }
        
        .btn-validate:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background-color: var(--error);
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }
        
        .no-messages {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }
        
        .no-messages i {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .message-header {
                flex-direction: column;
            }
            
            .message-actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
<div class="admin-container">
        <!-- Sidebar corrigée -->
        <div class="admin-sidebar" id="sidebar">
            <div class="admin-brand">
                <i class="fas fa-shield-alt"></i>
                <h1>ENSA Admin</h1>
            </div>
            
            <div class="admin-user">
                <i class="fas fa-user-cog"></i>
                <p><?= htmlspecialchars($_SESSION['admin_email']) ?></p>
            </div>
            
            <ul class="admin-menu">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="inscriptions.php" ><i class="fas fa-user-check"></i> Inscriptions</a></li>
                <li><a href="offres.php"><i class="fas fa-file-alt"></i> Offres</a></li>
                <li><a href="valider_forum.php" class="active"><i class="fas fa-comments"></i> Forum</a></li>
                <li><a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-tools"></i> Modération du Forum</h1>
                <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Tableau de bord</a>
            </div>
            
            <!-- Sujets à valider -->
            <div class="moderation-section">
                <h2 class="section-title"><i class="fas fa-comment-alt"></i> Sujets à valider</h2>
                
                <?php if ($stmt_sujets->rowCount() > 0): ?>
                    <ul class="message-list">
                        <?php while ($sujet = $stmt_sujets->fetch()): ?>
                            <li class="message-item">
                                <div class="message-header">
                                    <h3 class="message-title"><?= htmlspecialchars($sujet['titre']) ?></h3>
                                    <span class="message-category"><?= htmlspecialchars($sujet['categorie']) ?></span>
                                </div>
                                <div class="message-meta">
                                    Posté par <strong><?= htmlspecialchars($sujet['prenom'] . ' ' . $sujet['nom']) ?></strong> 
                                    le <?= date('d/m/Y H:i', strtotime($sujet['date_post'])) ?>
                                </div>
                                <div class="message-content">
                                    <?= nl2br(htmlspecialchars($sujet['contenu'])) ?>
                                </div>
                                <form action="traiter_message.php" method="POST" class="message-actions">
                                    <input type="hidden" name="type" value="sujet">
                                    <input type="hidden" name="id" value="<?= $sujet['id'] ?>">
                                    <button type="submit" name="action" value="valider" class="btn btn-validate">
                                        <i class="fas fa-check"></i> Valider
                                    </button>
                                    <button type="submit" name="action" value="supprimer" onclick="return confirm('Supprimer définitivement ce sujet ?')" class="btn btn-delete">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="no-messages">
                        <i class="fas fa-check-circle"></i>
                        <p>Aucun sujet en attente de validation</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Réponses à valider -->
            <div class="moderation-section">
                <h2 class="section-title"><i class="fas fa-reply"></i> Réponses à valider</h2>
                
                <?php if ($stmt_reponses->rowCount() > 0): ?>
                    <ul class="message-list">
                        <?php while ($reponse = $stmt_reponses->fetch()): ?>
                            <li class="message-item">
                                <div class="message-header">
                                    <h3 class="message-title">Réponse à : <?= htmlspecialchars($reponse['post_titre']) ?></h3>
                                </div>
                                <div class="message-meta">
                                    Posté par <strong><?= htmlspecialchars($reponse['prenom'] . ' ' . $reponse['nom']) ?></strong> 
                                    le <?= date('d/m/Y H:i', strtotime($reponse['date_post'])) ?>
                                </div>
                                <div class="message-content">
                                    <?= nl2br(htmlspecialchars($reponse['contenu'])) ?>
                                </div>
                                <form action="traiter_message.php" method="POST" class="message-actions">
                                    <input type="hidden" name="type" value="reponse">
                                    <input type="hidden" name="id" value="<?= $reponse['id'] ?>">
                                    <button type="submit" name="action" value="valider" class="btn btn-validate">
                                        <i class="fas fa-check"></i> Valider
                                    </button>
                                    <button type="submit" name="action" value="supprimer" onclick="return confirm('Supprimer définitivement cette réponse ?')" class="btn btn-delete">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <div class="no-messages">
                        <i class="fas fa-check-circle"></i>
                        <p>Aucune réponse en attente de validation</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Confirmation avant suppression
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const messageType = btn.closest('form').querySelector('[name="type"]').value;
                const messageTypeText = messageType === 'sujet' ? 'ce sujet' : 'cette réponse';
                
                if (!confirm(`Êtes-vous sûr de vouloir supprimer définitivement ${messageTypeText} ?`)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>