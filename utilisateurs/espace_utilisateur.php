<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['valide'] == 0) {
    header('Location: connexion.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT * FROM offres WHERE auteur_id = ? ORDER BY date_post DESC");
$stmt2->execute([$_SESSION['user_id']]);
$offres = $stmt2->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - ENSA Emplois & Stages</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f4a261;
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --card-shadow: 0 10px 20px -5px rgba(67, 97, 238, 0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: var(--dark);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Header */
        .main-header {
            background: var(--gradient);
            color: white;
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(67, 97, 238, 0.2);
        }
        
        .main-header::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .welcome-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .welcome-title .wave {
            animation: wave 2s infinite;
            transform-origin: 70% 70%;
        }
        
        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.7rem 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        /* Main Content */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }
        
        /* Action Cards */
        .action-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 5px solid var(--primary);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -5px rgba(67, 97, 238, 0.2);
        }
        
        .action-content h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .action-content p {
            color: #64748b;
            font-size: 0.95rem;
        }
        
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.8rem 1.8rem;
            background: var(--gradient);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .action-btn:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }
        
        .action-btn.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #e76f51 100%);
            box-shadow: 0 4px 15px rgba(244, 162, 97, 0.3);
        }
        
        .action-btn.warning:hover {
            background: linear-gradient(135deg, #e76f51 0%, var(--warning) 100%);
            box-shadow: 0 8px 20px rgba(244, 162, 97, 0.4);
        }
        
        /* Offres Section */
        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            color: var(--secondary);
            margin: 2rem 0 1.5rem;
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--gradient);
            border-radius: 2px;
        }
        
        .no-offres {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            text-align: center;
            color: #64748b;
        }
        
        .offres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        
        .offre-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            border-top: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .offre-card.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .offre-card:hover {
            transform: translateY(-10px) !important;
            box-shadow: 0 15px 30px -5px rgba(67, 97, 238, 0.25);
        }
        
        .offre-card h3 {
            color: var(--secondary);
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
        }
        
        .offre-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 1rem;
        }
        
        .offre-type {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: var(--light);
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .offre-date {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #64748b;
            font-size: 0.85rem;
        }
        
        .offre-status {
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.5rem;
        }
        
        .status-valid {
            color: #10b981;
        }
        
        .status-pending {
            color: #f59e0b;
        }
        
        .offre-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--primary);
            color: white;
            padding: 0.3rem 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            border-radius: 0 0 0 10px;
        }
        
        /* Animations */
        @keyframes wave {
            0% { transform: rotate(0deg); }
            10% { transform: rotate(14deg); }
            20% { transform: rotate(-8deg); }
            30% { transform: rotate(14deg); }
            40% { transform: rotate(-4deg); }
            50% { transform: rotate(10deg); }
            60% { transform: rotate(0deg); }
            100% { transform: rotate(0deg); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .offres-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .action-card {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            
            .action-content {
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            
            .section-title {
                font-size: 1.5rem;
                justify-content: center;
            }
            
            .section-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
        }
        
        @media (max-width: 480px) {
            .offres-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header animate__animated animate__fadeIn">
        <div class="header-content">
            <h1 class="welcome-title">
                Bienvenue, <?= htmlspecialchars($user['prenom']) ?> <span class="wave">👋</span>
            </h1>
            <a href="deconnexion.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Publier une offre -->
        <div class="action-card animate__animated animate__fadeInUp">
            <div class="action-content">
                <h2><i class="fas fa-bullhorn"></i> Publier une nouvelle offre</h2>
                <p>Ajoutez une nouvelle opportunité en quelques clics</p>
            </div>
            <a href="ajouter_offre.php" class="action-btn">
                <i class="fas fa-plus"></i> Publier
            </a>
        </div>

        <!-- Mes offres publiées -->
        <h2 class="section-title animate__animated animate__fadeIn">
            <i class="fas fa-file-alt"></i> Mes Offres Publiées
        </h2>

        <?php if (count($offres) === 0): ?>
            <div class="no-offres animate__animated animate__fadeIn">
                <p>Aucune offre publiée pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="offres-grid">
                <?php foreach ($offres as $index => $offre): ?>
                    <div class="offre-card" data-delay="<?= $index * 0.1 ?>">
                        <span class="offre-badge">OFFRE</span>
                        <h3><?= htmlspecialchars($offre['titre']) ?></h3>
                        <div class="offre-meta">
                            <span class="offre-type"><?= htmlspecialchars($offre['type_offre']) ?></span>
                            <span class="offre-date">
                                <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($offre['date_post'])) ?>
                            </span>
                        </div>
                        <p class="offre-status <?= $offre['valide'] ? 'status-valid' : 'status-pending' ?>">
                            <?= $offre['valide'] ? '✅ Validée' : '⏳ En attente de validation' ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Forum -->
        <div class="action-card animate__animated animate__fadeInUp">
            <div class="action-content">
                <h2><i class="fas fa-comments"></i> Forum Étudiant</h2>
                <p>Posez vos questions ou aidez les autres</p>
            </div>
            <a href="../forum/index_forum.php" class="action-btn warning">
                <i class="fas fa-arrow-right"></i> Accéder
            </a>
        </div>
    </div>

    <script>
        // Animation des cartes d'offres
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.offre-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay') || 0;
                        setTimeout(() => {
                            entry.target.classList.add('animate');
                        }, delay * 1000);
                    }
                });
            }, { threshold: 0.1 });
            
            cards.forEach(card => {
                observer.observe(card);
            });
            
            // Animation au survol des boutons
            const buttons = document.querySelectorAll('.action-btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', () => {
                    const icon = button.querySelector('i');
                    if (icon) {
                        icon.style.transform = 'translateX(5px)';
                    }
                });
                button.addEventListener('mouseleave', () => {
                    const icon = button.querySelector('i');
                    if (icon) {
                        icon.style.transform = 'translateX(0)';
                    }
                });
            });
        });
    </script>
</body>
</html>