<?php
session_start();
require_once '../config/db.php';

// Récupérer toutes les offres validées
$stmt = $pdo->prepare("SELECT * FROM offres WHERE valide = 1 ORDER BY date_post DESC");
$stmt->execute();
$offres = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toutes les Offres - ENSA Emplois & Stages</title>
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
            max-width: 1400px;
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
            font-size: 2.2rem;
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
        
        /* Offres Grid */
        .offres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .offre-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 1.8rem;
            transition: all 0.4s ease;
            border-top: 4px solid var(--primary);
            display: flex;
            flex-direction: column;
            height: 100%;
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
        
        .offre-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--primary);
            color: white;
            padding: 0.3rem 1.2rem;
            font-size: 0.7rem;
            font-weight: 600;
            border-radius: 0 0 0 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .offre-header {
            margin-bottom: 1.2rem;
        }
        
        .offre-title {
            font-size: 1.4rem;
            color: var(--secondary);
            margin-bottom: 0.8rem;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .offre-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 1rem;
        }
        
        .offre-type {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .offre-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray);
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        
        .offre-description {
            color: #475569;
            margin: 1rem 0;
            line-height: 1.7;
            flex-grow: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }
        
        .offre-footer {
            margin-top: auto;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f3f5;
        }
        
        .btn-details {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.7rem 1.5rem;
            background: var(--gradient);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-details:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }
        
        /* No Offres */
        .no-offres {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            text-align: center;
            max-width: 600px;
            margin: 2rem auto;
        }
        
        .no-offres i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }
        
        .no-offres h3 {
            font-size: 1.5rem;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }
        
        .no-offres p {
            color: var(--gray);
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
        @media (max-width: 1024px) {
            .offres-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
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
                font-size: 1.8rem;
            }
            
            .page-title i {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
        }
        
        @media (max-width: 480px) {
            .offres-grid {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="page-header animate__animated animate__fadeIn">
            <h1 class="page-title">
                <i class="fas fa-file-alt"></i>
                <span>Toutes les Offres Validées</span>
            </h1>
            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Retour à l'accueil</span>
            </a>
        </div>
        
        <?php if (count($offres) === 0): ?>
            <div class="no-offres animate__animated animate__fadeIn">
                <i class="fas fa-inbox"></i>
                <h3>Aucune offre disponible</h3>
                <p>Il n'y a actuellement aucune offre validée.</p>
            </div>
        <?php else: ?>
            <div class="offres-grid">
                <?php foreach ($offres as $index => $offre): ?>
                    <div class="offre-card" data-delay="<?= $index * 0.1 ?>">
                        <span class="offre-badge">Offre</span>
                        
                        <div class="offre-header">
                            <h3 class="offre-title"><?= htmlspecialchars($offre['titre']) ?></h3>
                            <div class="offre-meta">
                                <span class="offre-type"><?= htmlspecialchars($offre['type_offre']) ?></span>
                            </div>
                        </div>
                        
                        <div class="offre-date">
                            <i class="far fa-calendar-alt"></i>
                            Publié le <?= date('d/m/Y', strtotime($offre['date_post'])) ?>
                        </div>
                        
                        <div class="offre-description">
                            <?= nl2br(htmlspecialchars($offre['description'])) ?>
                        </div>
                        
                        <div class="offre-footer">
                            <a href="details_offre.php?id=<?= $offre['id'] ?>" class="btn-details">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
            const buttons = document.querySelectorAll('.btn-details');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', () => {
                    button.querySelector('i').style.transform = 'translateX(5px)';
                });
                button.addEventListener('mouseleave', () => {
                    button.querySelector('i').style.transform = 'translateX(0)';
                });
            });
        });
    </script>
</body>
</html>