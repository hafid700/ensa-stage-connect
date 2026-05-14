<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['valide'] == 0) {
    header('Location: connexion.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $type = $_POST['type_offre'];
    $auteur_id = $_SESSION['user_id'];

    if ($titre && $description && in_array($type, ['stage', 'emploi'])) {
        $stmt = $pdo->prepare("INSERT INTO offres (titre, description, type_offre, auteur_id, valide, date_post) VALUES (?, ?, ?, ?, 0, NOW())");
        $stmt->execute([$titre, $description, $type, $auteur_id]);
        $message = "✅ Offre soumise avec succès. Elle sera visible après validation.";
    } else {
        $message = "❌ Merci de remplir tous les champs correctement.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier une Offre - ENSA Emplois & Stages</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2c3e50;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --success: #2ecc71;
            --error: #e74c3c;
            --stage: #9b59b6;
            --emploi: #2ecc71;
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
            padding: 2rem;
            color: var(--secondary);
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .header h2 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .header h2 i {
            margin-right: 1rem;
        }
        
        .back-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            margin-top: 1rem;
            opacity: 0.8;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            opacity: 1;
            transform: translateX(-5px);
        }
        
        .back-link i {
            margin-right: 0.5rem;
        }
        
        .form-container {
            padding: 2rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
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
            margin-right: 1rem;
            font-size: 1.2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--secondary);
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .type-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .type-option {
            flex: 1;
            position: relative;
        }
        
        .type-option input {
            position: absolute;
            opacity: 0;
        }
        
        .type-option label {
            display: block;
            padding: 1rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .type-option input:checked + label {
            border-color: var(--primary);
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .type-option input:checked + label.stage {
            border-color: var(--stage);
            background-color: rgba(155, 89, 182, 0.1);
        }
        
        .type-option input:checked + label.emploi {
            border-color: var(--emploi);
            background-color: rgba(46, 204, 113, 0.1);
        }
        
        .type-option label i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 2rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-submit i {
            margin-right: 0.8rem;
        }
        
        .char-counter {
            text-align: right;
            font-size: 0.8rem;
            color: var(--secondary);
            opacity: 0.7;
            margin-top: 0.3rem;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .container {
                border-radius: 8px;
            }
            
            .header, .form-container {
                padding: 1.5rem;
            }
            
            .type-selector {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-bullhorn"></i> Publier une Offre</h2>
            <a href="espace_utilisateur.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour à votre espace</a>
        </div>
        
        <div class="form-container">
            <?php if (!empty($message)): ?>
                <div class="alert <?= strpos($message, '✅') !== false ? 'alert-success' : 'alert-error' ?>">
                    <i class="fas <?= strpos($message, '✅') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                    <?= $message ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="offerForm">
                <div class="form-group">
                    <label for="titre">Titre de l'offre *</label>
                    <input type="text" class="form-control" id="titre" name="titre" required maxlength="100">
                    <div class="char-counter"><span id="titleCounter">0</span>/100 caractères</div>
                </div>
                
                <div class="form-group">
                    <label>Type d'offre *</label>
                    <div class="type-selector">
                        <div class="type-option">
                            <input type="radio" id="stage" name="type_offre" value="stage" required>
                            <label for="stage" class="stage">
                                <i class="fas fa-graduation-cap"></i>
                                Stage
                            </label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="emploi" name="type_offre" value="emploi">
                            <label for="emploi" class="emploi">
                                <i class="fas fa-briefcase"></i>
                                Emploi
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description détaillée *</label>
                    <textarea class="form-control" id="description" name="description" required></textarea>
                    <div class="char-counter"><span id="descCounter">0</span>/2000 caractères</div>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Publier l'offre
                </button>
            </form>
        </div>
    </div>

    <script>
        // Compteur de caractères
        document.getElementById('titre').addEventListener('input', function() {
            document.getElementById('titleCounter').textContent = this.value.length;
        });
        
        document.getElementById('description').addEventListener('input', function() {
            document.getElementById('descCounter').textContent = this.value.length;
        });
        
        // Animation au focus
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentNode.querySelector('label').style.color = 'var(--primary)';
            });
            
            input.addEventListener('blur', function() {
                this.parentNode.querySelector('label').style.color = 'var(--secondary)';
            });
        });
        
        // Validation avant soumission
        document.getElementById('offerForm').addEventListener('submit', function(e) {
            const titre = document.getElementById('titre').value.trim();
            const description = document.getElementById('description').value.trim();
            const typeSelected = document.querySelector('input[name="type_offre"]:checked');
            
            if (!titre || !description || !typeSelected) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    </script>
</body>
</html>