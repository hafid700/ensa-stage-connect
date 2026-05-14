<?php
require_once '../config/db.php';

$erreurs = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $type = $_POST['type'];

    if (isset($_FILES['justificatif']) && $_FILES['justificatif']['error'] === 0) {
        $fichier_tmp = $_FILES['justificatif']['tmp_name'];
        $nom_original = $_FILES['justificatif']['name'];
        $taille = $_FILES['justificatif']['size'];
        $extension = strtolower(pathinfo($nom_original, PATHINFO_EXTENSION));
        $extensions_autorisees = ['jpg', 'jpeg', 'png', 'pdf'];

        if (!in_array($extension, $extensions_autorisees)) {
            $erreurs[] = "Format de fichier non autorisé.";
        }

        if ($taille > 2 * 1024 * 1024) {
            $erreurs[] = "Fichier trop volumineux (max 2 Mo).";
        }

        if (empty($erreurs)) {
            $nom_fichier = uniqid('justif_') . '.' . $extension;
            $chemin = '../uploads/justificatifs/' . $nom_fichier;

            if (!move_uploaded_file($fichier_tmp, $chemin)) {
                $erreurs[] = "Erreur lors du téléversement.";
            }
        }
    } else {
        $erreurs[] = "Fichier justificatif obligatoire.";
    }

    if (empty($erreurs)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, mot_de_passe, type, justificatif) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $hash, $type, $nom_fichier]);
        $success = "Inscription envoyée. En attente de validation par l'admin.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - ENSA Emplois & Stages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4bb543;
            --error-color: #ff3333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 800px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            animation: fadeIn 0.6s ease-in-out;
        }

        .register-hero {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .register-hero::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .register-hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -30px;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .register-hero h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .register-hero p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .register-hero img {
            width: 80%;
            max-width: 250px;
            margin-top: 20px;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.2));
            animation: float 4s ease-in-out infinite;
        }

        .register-form-container {
            flex: 1.5;
            padding: 40px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .register-header p {
            color: var(--dark-color);
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }

        .form-group input::placeholder {
            color: #adb5bd;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px 15px;
            background: #e9ecef;
            color: var(--dark-color);
            border: 2px dashed #adb5bd;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-button:hover {
            background: #dee2e6;
            border-color: var(--primary-color);
        }

        .file-input-button i {
            font-size: 1.2rem;
            color: var(--primary-color);
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .submit-btn {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .error {
            background-color: #ffebee;
            color: var(--error-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--error-color);
            animation: shake 0.5s ease-in-out;
        }

        .error ul {
            list-style: none;
        }

        .error li {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .success {
            background-color: #e8f5e9;
            color: var(--success-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success-color);
            animation: fadeIn 0.5s ease-in-out;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
            }

            .register-hero {
                padding: 30px 20px;
            }

            .register-form-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
<div class="register-container">
    <div class="register-hero">
        <h2>Rejoignez notre communauté</h2>
        <p>Accédez à des offres d'emploi et de stages exclusifs réservés aux étudiants et lauréats de l'ENSA</p>
        <img src="https://cdn-icons-png.flaticon.com/512/3131/3131715.png" alt="Étudiant illustration">
    </div>
    
    <div class="register-form-container">
        <div class="register-header">
            <h1>Créer un compte</h1>
            <p>Remplissez le formulaire pour vous inscrire</p>
        </div>

        <?php if (!empty($erreurs)): ?>
            <div class="error">
                <ul>
                    <?php foreach ($erreurs as $erreur) echo "<li>$erreur</li>"; ?>
                </ul>
            </div>
        <?php elseif ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="register-form">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Créez un mot de passe" required>
            </div>

            <div class="form-group">
                <label for="type">Type de profil</label>
                <select id="type" name="type" required>
                    <option value="" disabled selected>Sélectionnez votre profil</option>
                    <option value="etudiant">Étudiant</option>
                    <option value="laureat">Lauréat</option>
                </select>
            </div>

            <div class="form-group">
                <label>Justificatif (image/pdf, max 2 Mo)</label>
                <div class="file-input-wrapper">
                    <div class="file-input-button">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span id="file-name">Téléverser un fichier</span>
                    </div>
                    <input type="file" name="justificatif" accept=".jpg,.jpeg,.png,.pdf" required onchange="updateFileName(this)">
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-user-plus"></i> S'inscrire
            </button>
        </form>

        <div class="login-link">
            Déjà inscrit? <a href="connexion.php">Connectez-vous ici</a>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        const fileName = input.files[0] ? input.files[0].name : 'Téléverser un fichier';
        document.getElementById('file-name').textContent = fileName;
    }

    // Animation for form elements
    document.addEventListener('DOMContentLoaded', () => {
        const formGroups = document.querySelectorAll('.form-group');
        formGroups.forEach((group, index) => {
            group.style.opacity = '0';
            group.style.transform = 'translateY(20px)';
            group.style.animation = `fadeIn 0.5s ease forwards ${index * 0.1 + 0.3}s`;
        });
    });
</script>
</body>
</html>