<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: connexion.php');
    exit;
}

require_once '../config/db.php';

// Valider une offre
if (isset($_GET['valider'])) {
    $id = (int) $_GET['valider'];
    $stmt = $pdo->prepare("UPDATE offres SET valide = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: offres.php");
    exit;
}

// Supprimer une offre
if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM offres WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: offres.php");
    exit;
}

// Récupérer les offres non validées
$stmt = $pdo->query("
    SELECT o.*, u.nom, u.prenom
    FROM offres o
    JOIN users u ON o.auteur_id = u.id
    WHERE o.valide = 0
    ORDER BY o.date_post DESC
");
$offres = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offres en attente - Admin ENSA</title>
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
        
        /* Offres Table */
        .offres-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .offres-table th {
            background: var(--secondary);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 500;
        }
        
        .offres-table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        
        .offres-table tr:last-child td {
            border-bottom: none;
        }
        
        .offres-table tr:hover {
            background-color: #f9f9f9;
        }
        
        .offer-title {
            font-weight: 500;
            color: var(--secondary);
        }
        
        .offer-description {
            color: #555;
            font-size: 0.9rem;
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
        
        .offer-type {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .offer-type.stage {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--primary);
        }
        
        .offer-type.emploi {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success);
        }
        
        .offer-author {
            font-size: 0.9rem;
        }
        
        .offer-date {
            font-size: 0.8rem;
            color: var(--gray);
        }
        
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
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
        
        .btn i {
            margin-right: 0.3rem;
        }
        
        .no-offers {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .no-offers i {
            font-size: 2rem;
            color: var(--gray);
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
            
            .offres-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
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
                <li><a href="offres.php" class="active"><i class="fas fa-file-alt"></i> Offres</a></li>
                <li><a href="valider_forum.php"><i class="fas fa-comments"></i> Forum</a></li>
                <li><a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h2><i class="fas fa-file-alt"></i> Offres en attente</h2>
                <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour au tableau</a>
            </div>
            
            <?php if (count($offres) === 0): ?>
                <div class="no-offers">
                    <i class="fas fa-check-circle"></i>
                    <h3>Aucune offre à valider</h3>
                    <p>Toutes les offres ont été traitées.</p>
                </div>
            <?php else: ?>
                <table class="offres-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Auteur</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($offres as $offre): ?>
                            <tr>
                                <td>
                                    <div class="offer-title"><?= htmlspecialchars($offre['titre']) ?></div>
                                </td>
                                <td>
                                    <div class="offer-description"><?= nl2br(htmlspecialchars($offre['description'])) ?></div>
                                </td>
                                <td>
                                    <span class="offer-type <?= $offre['type_offre'] === 'Stage' ? 'stage' : 'emploi' ?>">
                                        <?= htmlspecialchars($offre['type_offre']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="offer-author"><?= htmlspecialchars($offre['prenom'] . ' ' . $offre['nom']) ?></div>
                                </td>
                                <td>
                                    <div class="offer-date"><?= date('d/m/Y', strtotime($offre['date_post'])) ?></div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="?valider=<?= $offre['id'] ?>" onclick="return confirm('Valider cette offre ?')" class="btn btn-validate">
                                            <i class="fas fa-check"></i> Valider
                                        </a>
                                        <a href="?supprimer=<?= $offre['id'] ?>" onclick="return confirm('Supprimer définitivement cette offre ?')" class="btn btn-delete">
                                            <i class="fas fa-times"></i> Supprimer
                                        </a>
                                    </div>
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
                if (!confirm('Êtes-vous sûr de vouloir supprimer définitivement cette offre ?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>