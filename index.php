<?php
session_start();
require_once 'config/db.php';

// Récupérer les dernières offres validées
$stmt = $pdo->prepare("SELECT * FROM offres WHERE valide = 1 ORDER BY date_post DESC LIMIT 6");
$stmt->execute();
$offres_valides = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - ENSA Emplois & Stages</title>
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
            line-height: 1.6;
            color: var(--dark);
            background-color: #f8fafc;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background: var(--gradient);
            color: white;
            padding: 6rem 0 4rem;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        header::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .header-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 3.2rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .header-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        /* User Info */
        .user-info {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin-bottom: 3rem;
            position: relative;
            z-index: 1;
            transform: translateY(-50px);
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .welcome-message {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
        
        .welcome-message .wave {
            animation: wave 2s infinite;
            display: inline-block;
            transform-origin: 70% 70%;
        }
        
        .badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: var(--primary-light);
            color: white;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        /* Navigation */
        .nav-links, .auth-links {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 2rem 0 1rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
        }
        
        .btn:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(67, 97, 238, 0.4);
        }
        
        .btn-accent {
            background: var(--accent);
            box-shadow: 0 4px 10px rgba(247, 37, 133, 0.3);
        }
        
        .btn-accent:hover {
            background: #d91a6d;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            box-shadow: none;
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Offres Section */
        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            color: var(--secondary);
            margin: 3rem 0 1.5rem;
            position: relative;
            display: inline-block;
        }
        
        .section-title i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60%;
            height: 4px;
            background: var(--gradient);
            border-radius: 2px;
        }
        
        .offres-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin: 2rem 0 3rem;
        }
        
        .offre-card {
            background: white;
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            border-top: 4px solid var(--primary);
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
            font-size: 1.3rem;
        }
        
        .offre-type {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: var(--light);
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .offre-date {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .offre-desc {
            color: #475569;
            margin: 1rem 0;
            line-height: 1.7;
        }
        
        .see-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 2rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
        
        .see-all:hover {
            color: var(--secondary);
            background: rgba(67, 97, 238, 0.1);
            text-decoration: none;
        }
        
        .see-all i {
            transition: transform 0.3s ease;
        }
        
        .see-all:hover i {
            transform: translateX(5px);
        }
        
        /* No Offres */
        .no-offres {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin: 2rem 0;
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
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        /* Floating Elements */
        .floating {
            position: absolute;
            z-index: 1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-1 {
            top: 20%;
            left: 5%;
            width: 40px;
            opacity: 0.6;
            animation-delay: 0s;
        }
        
        .floating-2 {
            bottom: 15%;
            right: 8%;
            width: 60px;
            opacity: 0.4;
            animation-delay: 1s;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            h1 {
                font-size: 2.5rem;
            }
            
            .offres-list {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            header {
                padding: 4rem 0 3rem;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .header-subtitle {
                font-size: 1rem;
            }
            
            .user-info {
                padding: 1.5rem;
                transform: translateY(-30px);
            }
            
            .offres-list {
                grid-template-columns: 1fr;
            }
            
            .nav-links, .auth-links {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1 class="animate__animated animate__fadeInDown"> ENSA Stages & Emplois</h1>
            <p class="header-subtitle animate__animated animate__fadeIn animate__delay-1s">La plateforme exclusive pour les étudiants et lauréats de l'ENSA</p>
            
            <!-- Floating elements -->
            <img src="https://cdn-icons-png.flaticon.com/512/3131/3131715.png" class="floating floating-1 animate__animated animate__fadeIn animate__delay-2s" alt="Floating icon">
            <img src="https://cdn-icons-png.flaticon.com/512/3281/3281289.png" class="floating floating-2 animate__animated animate__fadeIn animate__delay-3s" alt="Floating icon">
        </div>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="user-info animate__animated animate__fadeInUp">
                <div class="welcome-message">
                    <span>Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['user_prenom']); ?></strong></span>
                    <span class="wave">👋</span>
                </div>
                <p>Profil : <span class="badge"><?php echo htmlspecialchars($_SESSION['user_type']); ?></span></p>

                <div class="nav-links">
                    <a href="utilisateurs/profil.php" class="btn"><i class="fas fa-user"></i> Mon profil</a>
                    <a href="utilisateurs/espace_utilisateur.php" class="btn"><i class="fas fa-home"></i> Mon espace</a>
                    <a href="forum/index_forum.php" class="btn"><i class="fas fa-comments"></i> Forum</a>
                    <a href="logout.php" class="btn btn-accent"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </div>

                <?php if ($_SESSION['user_type'] === 'admin'): ?>
                    <a href="admin/" class="btn"><i class="fas fa-cog"></i> Accès admin</a>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="user-info animate__animated animate__fadeInUp">
                <div class="auth-links">
                    <a href="utilisateurs/connexion.php" class="btn"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                    <a href="utilisateurs/inscription.php" class="btn"><i class="fas fa-user-plus"></i> Inscription</a>
                    <a href="admin/index.php" class="btn btn-accent"><i class="fas fa-lock"></i> Mode administrateur</a>
                </div>
            </div>
        <?php endif; ?>

        <h2 class="section-title animate__animated animate__fadeIn"><i class="fas fa-bullhorn"></i> Dernières Offres Validées</h2>

        <?php if (count($offres_valides) === 0): ?>
            <div class="no-offres animate__animated animate__fadeIn">
                <p>Aucune offre disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="offres-list">
                <?php foreach ($offres_valides as $index => $offre): ?>
                    <div class="offre-card" data-delay="<?= $index * 0.1 ?>">
                        <h3><?= htmlspecialchars($offre['titre']) ?></h3>
                        <span class="offre-type"><?= htmlspecialchars($offre['type_offre']) ?></span>
                        <p class="offre-date"><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($offre['date_post'])) ?></p>
                        <p class="offre-desc"><?= nl2br(htmlspecialchars(substr($offre['description'], 0, 120))) ?>...</p>
                        <a href="offres/details_offre.php?id=<?= $offre['id'] ?>" class="see-all">Voir plus <i class="fas fa-arrow-right"></i></a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <a href="offres/toutes_les_offres.php" class="see-all animate__animated animate__fadeIn">Voir toutes les offres <i class="fas fa-arrow-right"></i></a>
    </main>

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
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', () => {
                    button.querySelector('i').style.transform = 'translateX(3px)';
                });
                button.addEventListener('mouseleave', () => {
                    button.querySelector('i').style.transform = 'translateX(0)';
                });
            });
        });
    </script>
</body>
</html>