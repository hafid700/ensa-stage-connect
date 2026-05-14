<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: connexion.php');
    exit;
}

require_once '../config/db.php';

// Traitement de validation
if (isset($_GET['valider'])) {
    $id = (int) $_GET['valider'];
    $stmt = $pdo->prepare("UPDATE users SET valide = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: inscriptions.php");
    exit;
}

// Traitement de suppression
if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];

    // Supprimer le justificatif (fichier)
    $stmt = $pdo->prepare("SELECT justificatif FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $fichier = $stmt->fetchColumn();
    if ($fichier && file_exists("../uploads/$fichier")) {
        unlink("../uploads/$fichier");
    }

    // Supprimer l'utilisateur
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: inscriptions.php");
    exit;
}

// Récupérer les inscriptions en attente
$stmt = $pdo->query("SELECT * FROM users WHERE valide = 0 ORDER BY date_inscription DESC");
$inscriptions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscriptions en attente - Admin ENSA</title>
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
        
        .no-data {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .no-data i {
            font-size: 2rem;
            color: var(--gray);
            margin-bottom: 1rem;
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .users-table th {
            background: var(--secondary);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 500;
        }
        
        .users-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .users-table tr:last-child td {
            border-bottom: none;
        }
        
        .users-table tr:hover {
            background-color: #f9f9f9;
        }
        
        .action-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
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
        
        .file-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            text-decoration: none;
        }
        
        .file-link:hover {
            text-decoration: underline;
        }
        
        .file-link i {
            margin-right: 0.3rem;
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
            
            .users-table {
                display: block;
                overflow-x: auto;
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
                <li><a href="inscriptions.php" class="active"><i class="fas fa-user-check"></i> Inscriptions</a></li>
                <li><a href="offres.php"><i class="fas fa-file-alt"></i> Offres</a></li>
                <li><a href="valider_forum.php"><i class="fas fa-comments"></i> Forum</a></li>
                <li><a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h2><i class="fas fa-user-clock"></i> Inscriptions en attente</h2>
                <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour au tableau</a>
            </div>
            
            <?php if (count($inscriptions) === 0): ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <h3>Aucune inscription en attente</h3>
                    <p>Tous les comptes sont validés pour le moment.</p>
                </div>
            <?php else: ?>
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Justificatif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscriptions as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['nom']) ?></td>
                                <td><?= htmlspecialchars($user['prenom']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['type']) ?></td>
                                <td>
                                    <?php if (!empty($user['justificatif'])): ?>
                                        <a href="../uploads/justificatifs/<?= urlencode($user['justificatif']) ?>" target="_blank" class="file-link">
                                            <i class="fas fa-file-alt"></i> Voir
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--gray);">Aucun fichier</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?valider=<?= $user['id'] ?>" onclick="return confirm('Valider ce compte ?')" class="action-btn btn-validate">
                                        <i class="fas fa-check"></i> Valider
                                    </a>
                                    <a href="?supprimer=<?= $user['id'] ?>" onclick="return confirm('Supprimer définitivement ce compte ?')" class="action-btn btn-delete">
                                        <i class="fas fa-times"></i> Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Confirmation avant suppression
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (!confirm('Êtes-vous sûr de vouloir supprimer définitivement ce compte ?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
