<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - ENSA Emplois & Stages</title>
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
            --warning: #f39c12;
            --error: #e74c3c;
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
            padding: 0;
            margin: 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .forum-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .forum-header h1 {
            color: var(--secondary);
            font-size: 2rem;
            display: flex;
            align-items: center;
        }
        
        .forum-header h1 i {
            margin-right: 0.8rem;
            color: var(--primary);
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
            transform: translateX(-3px);
        }
        
        .back-link i {
            margin-right: 0.5rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            border-left: 4px solid var(--success);
            color: var(--success);
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--error);
            color: var(--error);
        }
        
        .alert i {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }
        
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .category-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-top: 4px solid var(--primary);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .category-icon {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .category-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        
        .category-link {
            color: var(--secondary);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .category-link:hover .category-title {
            color: var(--primary);
        }
        
        .new-topic-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .new-topic-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .new-topic-btn i {
            margin-right: 0.5rem;
        }
        
        .login-notice {
            background: white;
            padding: 1rem;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-top: 2rem;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .forum-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .forum-header h1 {
                margin-bottom: 1rem;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="forum-header">
            <h1><i class="fas fa-comments"></i> Forum ENSA Emplois & Stages</h1>
            <a href="../index.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
        </div>
        
        <!-- Messages d'alerte -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'sujet_attente'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Sujet soumis avec succès. Il sera publié après validation par un administrateur.
            </div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'champs_vides'): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                Veuillez remplir tous les champs.
            </div>
        <?php endif; ?>
        
        <h2>Catégories de discussion</h2>
        
        <div class="categories-grid">
            <div class="category-card">
                <a href="categorie.php?cat=Stages" class="category-link">
                    <div class="category-icon"><i class="fas fa-briefcase"></i></div>
                    <h3 class="category-title">Stages</h3>
                    <p>Discussions sur les opportunités de stages</p>
                </a>
            </div>
            
            <div class="category-card">
                <a href="categorie.php?cat=Emplois" class="category-link">
                    <div class="category-icon"><i class="fas fa-user-tie"></i></div>
                    <h3 class="category-title">Emplois</h3>
                    <p>Offres d'emploi et conseils carrière</p>
                </a>
            </div>
            
            <div class="category-card">
                <a href="categorie.php?cat=Conseils" class="category-link">
                    <div class="category-icon"><i class="fas fa-lightbulb"></i></div>
                    <h3 class="category-title">Conseils</h3>
                    <p>Astuces et recommandations professionnelles</p>
                </a>
            </div>
            
            <div class="category-card">
                <a href="categorie.php?cat=Divers" class="category-link">
                    <div class="category-icon"><i class="fas fa-puzzle-piece"></i></div>
                    <h3 class="category-title">Divers</h3>
                    <p>Sujets variés liés à la vie professionnelle</p>
                </a>
            </div>
        </div>
        
        <?php if (isset($_SESSION['user_id']) && $_SESSION['valide'] == 1): ?>
            <a href="nouveau_sujet.php" class="new-topic-btn">
                <i class="fas fa-plus"></i> Créer un nouveau sujet
            </a>
        <?php else: ?>
            <div class="login-notice">
                <p><i class="fas fa-info-circle"></i> Connectez-vous avec un compte validé pour participer aux discussions.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>