<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['valide'] != 1) {
    header("Location: ../utilisateurs/connexion.php");
    exit;
}

$categories = ['Stages', 'Emplois', 'Conseils', 'Divers'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau sujet - Forum ENSA</title>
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
            --warning: #f39c12;
            --stage: #9b59b6;
            --emploi: #2ecc71;
            --conseil: #3498db;
            --divers: #f39c12;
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
        
        .forum-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: fadeIn 0.4s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .forum-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
        }
        
        .forum-header h1 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }
        
        .forum-header h1 i {
            margin-right: 1rem;
        }
        
        .back-link {
            color: white;
            text-decoration: none;
            margin-left: auto;
            display: flex;
            align-items: center;
            opacity: 0.9;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            opacity: 1;
            transform: translateX(-3px);
        }
        
        .back-link i {
            margin-right: 0.5rem;
        }
        
        .form-container {
            padding: 2rem;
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
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%232c3e50' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px;
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
        }
        
        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .btn-submit i {
            margin-right: 0.5rem;
        }
        
        .char-counter {
            text-align: right;
            font-size: 0.8rem;
            color: var(--secondary);
            opacity: 0.7;
            margin-top: 0.3rem;
        }
        
        /* Styles spécifiques aux catégories */
        .category-stage { border-left: 4px solid var(--stage); }
        .category-emploi { border-left: 4px solid var(--emploi); }
        .category-conseil { border-left: 4px solid var(--conseil); }
        .category-divers { border-left: 4px solid var(--divers); }
        
        @media (max-width: 768px) {
            .forum-container {
                margin: 1rem;
                border-radius: 8px;
            }
            
            .forum-header, .form-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="forum-container">
        <div class="forum-header">
            <h1><i class="fas fa-plus-circle"></i> Créer un nouveau sujet</h1>
            <a href="index_forum.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour au forum</a>
        </div>
        
        <div class="form-container">
            <form action="traiter_nouveau_sujet.php" method="POST" id="topicForm">
                <div class="form-group">
                    <label for="categorie">Catégorie *</label>
                    <select class="form-control" name="categorie" id="categorie" required>
                        <?php foreach ($categories as $cat): 
                            $class = strtolower($cat);
                        ?>
                            <option value="<?= htmlspecialchars($cat) ?>" data-class="category-<?= $class ?>">
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="titre">Titre du sujet *</label>
                    <input type="text" class="form-control" name="titre" id="titre" required maxlength="255">
                    <div class="char-counter"><span id="titleCounter">0</span>/255 caractères</div>
                </div>
                
                <div class="form-group">
                    <label for="contenu">Contenu *</label>
                    <textarea class="form-control" name="contenu" id="contenu" required></textarea>
                    <div class="char-counter"><span id="contentCounter">0</span>/2000 caractères</div>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Publier le sujet
                </button>
            </form>
        </div>
    </div>

    <script>
        // Compteurs de caractères
        document.getElementById('titre').addEventListener('input', function() {
            document.getElementById('titleCounter').textContent = this.value.length;
        });
        
        document.getElementById('contenu').addEventListener('input', function() {
            document.getElementById('contentCounter').textContent = this.value.length;
        });
        
        // Changement de style selon la catégorie
        const categorySelect = document.getElementById('categorie');
        const formContainer = document.querySelector('.form-container');
        
        categorySelect.addEventListener('change', function() {
            // Supprime les anciennes classes
            formContainer.classList.remove(
                'category-stage', 'category-emploi', 
                'category-conseil', 'category-divers'
            );
            
            // Ajoute la nouvelle classe
            const selectedOption = this.options[this.selectedIndex];
            const categoryClass = selectedOption.getAttribute('data-class');
            formContainer.classList.add(categoryClass);
        });
        
        // Initialisation
        const initialOption = categorySelect.options[categorySelect.selectedIndex];
        formContainer.classList.add(initialOption.getAttribute('data-class'));
        
        // Validation avant soumission
        document.getElementById('topicForm').addEventListener('submit', function(e) {
            const titre = document.getElementById('titre').value.trim();
            const contenu = document.getElementById('contenu').value.trim();
            
            if (!titre || !contenu) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    </script>
</body>
</html>