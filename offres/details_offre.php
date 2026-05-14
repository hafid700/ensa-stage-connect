<?php
session_start();
require_once '../config/db.php';

// Vérifier si l'ID de l'offre est passé en paramètre
if (!isset($_GET['id'])) {
    header('Location: toutes_les_offres.php');
    exit;
}

$id_offre = (int)$_GET['id'];

// Récupérer les détails de l'offre
$stmt = $pdo->prepare("
    SELECT o.*, u.nom, u.prenom, u.email 
    FROM offres o
    JOIN users u ON o.auteur_id = u.id
    WHERE o.id = ? AND o.valide = 1
");
$stmt->execute([$id_offre]);
$offre = $stmt->fetch();

// Si l'offre n'existe pas ou n'est pas validée
if (!$offre) {
    header('Location: toutes_les_offres.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($offre['titre']) ?> - Détails Offre</title>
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
            --gray: #64748b;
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
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(67, 97, 238, 0.05);
            border-radius: 50%;
            z-index: -1;
        }
        
        .main-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(67, 97, 238, 0.1);
            position: relative;
        }
        
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100px;
            height: 2px;
            background: var(--gradient);
        }
        
        .page-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-title i {
            background: var(--gradient);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.7rem 1.5rem;
            background: white;
            color: var(--primary);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(67, 97, 238, 0.1);
        }
        
        .back-link:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }
        
        /* Offer Details */
        .offer-details {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .offer-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--gradient);
        }
        
        .offer-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f1f3f5;
        }
        
        .offer-title {
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 0.8rem;
            font-weight: 700;
        }
        
        .offer-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .offer-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .offer-meta-item i {
            color: var(--primary);
        }
        
        .offer-type {
            display: inline-block;
            padding: 0.4rem 1.2rem;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-right: 1rem;
        }
        
        .offer-content {
            margin: 2rem 0;
        }
        
        .offer-section {
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.6s ease;
        }
        
        .offer-section h3 {
            font-size: 1.3rem;
            color: var(--secondary);
            margin-bottom: 1.2rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #f1f3f5;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .offer-section h3 i {
            color: var(--primary);
            width: 30px;
            height: 30px;
            background: rgba(67, 97, 238, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        
        .offer-section p {
            color: #475569;
            line-height: 1.8;
            margin-bottom: 1.2rem;
        }
        
        /* Author Card */
        .author-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.8rem;
            margin-top: 3rem;
            border-left: 3px solid var(--primary);
            animation: fadeInUp 0.6s ease 0.2s forwards;
            opacity: 0;
        }
        
        .author-title {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .author-name {
            font-size: 1.3rem;
            color: var(--secondary);
            margin-bottom: 0.8rem;
            font-weight: 600;
        }
        
        .author-email {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .author-email:hover {
            color: var(--secondary);
            transform: translateX(5px);
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 3rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0.9rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn i {
            transition: transform 0.3s ease;
        }
        
        .btn-primary {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }
        
        .btn-primary:hover i {
            transform: translateX(5px);
        }
        
        .btn-outline {
            background: white;
            border: 2px solid var(--primary);
            color: var(--primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .btn-outline:hover {
            background: rgba(67, 97, 238, 0.05);
            transform: translateY(-3px);
        }
        
        /* Animations */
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
        @media (max-width: 768px) {
            .main-container {
                padding: 1.5rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
            
            .page-title i {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
            
            .offer-title {
                font-size: 1.6rem;
            }
            
            .offer-meta {
                gap: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="page-header animate__animated animate__fadeIn">
            <h1 class="page-title">
                <i class="fas fa-file-alt"></i>
                <span>Détails de l'offre</span>
            </h1>
            <a href="toutes_les_offres.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Retour aux offres</span>
            </a>
        </div>
        
        <div class="offer-details animate__animated animate__fadeInUp">
            <div class="offer-header">
                <h2 class="offer-title"><?= htmlspecialchars($offre['titre']) ?></h2>
                <div class="offer-meta">
                    <span class="offer-type"><?= htmlspecialchars($offre['type_offre']) ?></span>
                    <span class="offer-meta-item">
                        <i class="far fa-calendar-alt"></i>
                        Publiée le <?= date('d/m/Y', strtotime($offre['date_post'])) ?>
                    </span>
                    <?php if (!empty($offre['date_limite'])): ?>
                        <span class="offer-meta-item">
                            <i class="fas fa-clock"></i>
                            Date limite: <?= date('d/m/Y', strtotime($offre['date_limite'])) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="offer-content">
                <div class="offer-section">
                    <h3><i class="fas fa-align-left"></i> Description</h3>
                    <p><?= nl2br(htmlspecialchars($offre['description'])) ?></p>
                </div>
                
                <?php if (!empty($offre['competences'])): ?>
                <div class="offer-section">
                    <h3><i class="fas fa-tools"></i> Compétences requises</h3>
                    <p><?= nl2br(htmlspecialchars($offre['competences'])) ?></p>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($offre['avantages'])): ?>
                <div class="offer-section">
                    <h3><i class="fas fa-star"></i> Avantages</h3>
                    <p><?= nl2br(htmlspecialchars($offre['avantages'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="author-card animate__animated">
                <div class="author-title">Offre publiée par</div>
                <div class="author-name"><?= htmlspecialchars($offre['prenom'] . ' ' . $offre['nom']) ?></div>
                <a href="mailto:<?= htmlspecialchars($offre['email']) ?>" class="author-email">
                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($offre['email']) ?>
                </a>
            </div>
            
            <div class="action-buttons">
                <a href="toutes_les_offres.php" class="btn btn-outline">
                    <i class="fas fa-list"></i> Voir toutes les offres
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="postuler.php?id=<?= $offre['id'] ?>" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Postuler maintenant
                    </a>
                <?php else: ?>
                    <a href="../utilisateurs/connexion.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Se connecter pour postuler
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Animation for buttons on hover
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.btn');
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