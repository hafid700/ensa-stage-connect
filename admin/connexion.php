<?php
session_start();
require_once '../config/db.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérification des champs
    if (empty($email) || empty($mot_de_passe)) {
        $erreurs[] = "Veuillez remplir tous les champs.";
    } else {
        // Rechercher l'admin par email
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
            // Connexion OK → créer la session admin
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            header('Location: index.php'); // tableau de bord
            exit;
        } else {
            $erreurs[] = "Email ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - ENSA Emplois & Stages</title>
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
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .admin-login-container {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
        }
        
        .admin-login-header {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .admin-login-header h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .admin-login-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .admin-icon {
            position: absolute;
            top: -20px;
            right: 20px;
            background: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: var(--secondary);
            font-size: 1.5rem;
        }
        
        .admin-login-body {
            padding: 30px;
        }
        
        .alert-errors {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid var(--error);
            color: var(--error);
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .alert-errors ul {
            margin-left: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--secondary);
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            width: 100%;
        }
        
        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid var(--secondary);
            color: var(--secondary);
            margin-top: 10px;
        }
        
        .btn-outline:hover {
            background: var(--secondary);
            color: white;
        }
        
        .login-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #eee;
            font-size: 0.9rem;
            color: #777;
        }
        
        .login-footer a {
            color: var(--secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .login-footer a:hover {
            color: var(--primary);
            text-decoration: underline;
        }
        
        .login-footer a i {
            margin-right: 5px;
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
        
        @media (max-width: 576px) {
            .admin-login-container {
                border-radius: 8px;
            }
            
            .admin-login-header {
                padding: 20px;
            }
            
            .admin-login-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-header">
            <div class="admin-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h2>Connexion Administrateur</h2>
            <p>ENSA Emplois & Stages - Accès sécurisé</p>
        </div>
        
        <div class="admin-login-body">
            <?php if (!empty($erreurs)): ?>
                <div class="alert-errors">
                    <i class="fas fa-exclamation-triangle"></i>
                    <ul>
                        <?php foreach ($erreurs as $e): ?>
                            <li><?= $e ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email administratif</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="admin@ensa.com">
                </div>
                
                <div class="form-group">
                    <label for="mot_de_passe"><i class="fas fa-key"></i> Mot de passe</label>
                    <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                
                <a href="inscription.php" class="btn btn-outline">
                    <i class="fas fa-user-plus"></i> Créer un compte admin
                </a>
            </form>
        </div>
        
        <div class="login-footer">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Retour à l'accueil public</a>
        </div>
    </div>

    <script>
        // Focus sur le premier champ
        document.getElementById('email').focus();
    </script>
</body>
</html>