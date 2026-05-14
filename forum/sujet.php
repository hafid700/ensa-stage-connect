<?php
session_start();
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$sujet_id = (int) $_GET['id'];

// Récupérer les infos du sujet
$stmt = $pdo->prepare("SELECT forum_posts.*, users.nom, users.prenom 
                       FROM forum_posts 
                       JOIN users ON forum_posts.auteur_id = users.id
                       WHERE forum_posts.id = ? AND forum_posts.valide = 1");
$stmt->execute([$sujet_id]);
$sujet = $stmt->fetch();

if (!$sujet) {
    // Afficher une page d'erreur complète plutôt que de rediriger
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Sujet introuvable - Forum ENSA</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
        <style>
            /* Styles CSS identiques à ceux du template principal */
            :root {
                --primary-color: #4361ee;
                --secondary-color: #3f37c9;
                --accent-color: #4cc9f0;
                --light-color: #f8f9fa;
                --dark-color: #212529;
                --danger-color: #d9534f;
                --border-radius: 8px;
            }
            body {
                font-family: 'Open Sans', sans-serif;
                background-color: #f5f7ff;
                padding: 20px;
            }
            .container {
                max-width: 1000px;
                margin: 30px auto;
                background: white;
                padding: 30px;
                border-radius: var(--border-radius);
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            .alert-danger {
                background-color: #f8d7da;
                color: #721c24;
                padding: 20px;
                border-radius: var(--border-radius);
                border-left: 4px solid var(--danger-color);
                margin-bottom: 20px;
            }
            .back-link {
                display: inline-block;
                margin-top: 20px;
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 600;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="alert-danger">
                <h2>Sujet introuvable</h2>
                <p>Le sujet que vous recherchez n'existe pas ou n'a pas encore été validé par un administrateur.</p>
            </div>
            <a href="index.php" class="back-link">Retour à l'accueil du forum</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Récupérer les réponses validées
$stmt_reponses = $pdo->prepare("SELECT forum_reponses.*, users.nom, users.prenom 
                                FROM forum_reponses 
                                JOIN users ON forum_reponses.auteur_id = users.id
                                WHERE forum_reponses.post_id = ? AND forum_reponses.valide = 1 
                                ORDER BY forum_reponses.date_post ASC");
$stmt_reponses->execute([$sujet_id]);
$reponses = $stmt_reponses->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($sujet['titre']) ?> - Forum ENSA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4bb543;
            --warning-color: #f0ad4e;
            --danger-color: #d9534f;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #f5f7ff;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-color));
        }

        h1, h2, h3 {
            font-family: 'Poppins', sans-serif;
            color: var(--primary-color);
            margin-bottom: 20px;
            position: relative;
        }

        h1 {
            font-size: 2.2rem;
            padding-bottom: 10px;
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--accent-color);
        }

        h2 {
            font-size: 1.8rem;
            margin-top: 30px;
        }

        h3 {
            font-size: 1.4rem;
            color: var(--secondary-color);
        }

        .post-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .author-badge {
            background-color: var(--primary-color);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .post-content {
            background-color: var(--light-color);
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            border-left: 3px solid var(--primary-color);
        }

        .reponses-container {
            margin-top: 30px;
        }

        .reponse {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-left: 3px solid var(--accent-color);
            transition: var(--transition);
            position: relative;
        }

        .reponse:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .reponse-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .reponse-author {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .reponse-date {
            font-style: italic;
        }

        .reponse-content {
            padding: 10px 0;
        }

        .no-reponses {
            text-align: center;
            padding: 30px;
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            color: #6c757d;
            font-style: italic;
        }

        .reply-form {
            margin-top: 40px;
            background-color: var(--light-color);
            padding: 25px;
            border-radius: var(--border-radius);
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-family: inherit;
            font-size: 1rem;
            margin-bottom: 15px;
            transition: var(--transition);
            resize: vertical;
            min-height: 150px;
        }

        textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .login-message {
            text-align: center;
            padding: 20px;
            background-color: #fff3cd;
            border-radius: var(--border-radius);
            color: #856404;
            margin-top: 30px;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .back-link::before {
            content: '←';
            margin-right: 5px;
        }

        .alert {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--danger-color);
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($sujet['titre']) ?></h1>
        
        <div class="post-meta">
            <span class="author-badge"><?= htmlspecialchars($sujet['prenom'] . ' ' . $sujet['nom']) ?></span>
            <span>Posté le <?= date('d/m/Y à H:i', strtotime($sujet['date_post'])) ?></span>
        </div>
        
        <div class="post-content">
            <p><?= nl2br(htmlspecialchars($sujet['contenu'])) ?></p>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'attente_validation'): ?>
            <div class="alert alert-success">
                ✅ Votre réponse a été enregistrée et est en attente de validation par un administrateur.
            </div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'vide'): ?>
            <div class="alert alert-danger">
                ❌ Le contenu de la réponse ne peut pas être vide.
            </div>
        <?php endif; ?>

        <div class="reponses-container">
            <h2>Réponses</h2>

            <?php if (count($reponses) === 0): ?>
                <div class="no-reponses">
                    <p>Aucune réponse pour le moment. Soyez le premier à participer !</p>
                </div>
            <?php else: ?>
                <?php foreach ($reponses as $rep): ?>
                    <div class="reponse">
                        <div class="reponse-meta">
                            <span class="reponse-author"><?= htmlspecialchars($rep['prenom'] . ' ' . $rep['nom']) ?></span>
                            <span class="reponse-date"><?= date('d/m/Y à H:i', strtotime($rep['date_post'])) ?></span>
                        </div>
                        <div class="reponse-content">
                            <p><?= nl2br(htmlspecialchars($rep['contenu'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['user_id']) && $_SESSION['valide'] == 1): ?>
            <div class="reply-form">
                <h3>Ajouter une réponse</h3>
                <form action="repondre.php" method="POST">
                    <input type="hidden" name="post_id" value="<?= $sujet_id ?>">
                    <textarea name="contenu" placeholder="Votre réponse..." required></textarea>
                    <button type="submit">Envoyer la réponse</button>
                </form>
            </div>
        <?php else: ?>
            <div class="login-message">
                <p>Connectez-vous avec un compte validé pour participer à la discussion.</p>
            </div>
        <?php endif; ?>

        <a href="categorie.php?cat=<?= urlencode($sujet['categorie']) ?>" class="back-link">Retour à la catégorie</a>
    </div>
</body>
</html>