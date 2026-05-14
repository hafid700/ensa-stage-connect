<?php
require_once '../config/db.php';
$erreurs = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirm = $_POST['confirm'];

    // Validation
    if (empty($email) || empty($mot_de_passe) || empty($confirm)) {
        $erreurs[] = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    } elseif ($mot_de_passe !== $confirm) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    // Vérifier si l’email est déjà utilisé
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $erreurs[] = "Cet email est déjà utilisé.";
    }

    // Insertion si tout est OK
    if (empty($erreurs)) {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin (email, mot_de_passe) VALUES (?, ?)");
        $stmt->execute([$email, $hash]);
        $success = "Compte administrateur créé avec succès.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Admin</title>
</head>
<body>

<h2>Créer un compte administrateur</h2>

<?php if ($success): ?>
    <p style="color: green;"><?= $success ?></p>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
    <ul style="color: red;">
        <?php foreach ($erreurs as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="mot_de_passe" required><br><br>

    <label>Confirmation du mot de passe :</label><br>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Créer le compte</button>
</form>

<p><a href="../index.php">← Retour</a></p>

</body>
</html>
