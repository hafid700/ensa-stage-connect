<?php
session_start();
require_once '../config/db.php';

$categorie = $_GET['cat'] ?? '';
$categories_autorisees = ['Stages', 'Emplois', 'Conseils', 'Divers'];

if (!in_array($categorie, $categories_autorisees)) {
    echo "<p>❌ Catégorie invalide.</p>";
    
    exit;
}

$stmt = $pdo->prepare("SELECT f.id, f.titre, f.date_post, u.nom, u.prenom 
                       FROM forum_posts f 
                       JOIN users u ON f.auteur_id = u.id 
                       WHERE f.categorie = ? AND f.valide = 1 
                       ORDER BY f.date_post DESC");
$stmt->execute([$categorie]);
$sujets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Forum - <?= htmlspecialchars($categorie) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">

    <!-- Header -->
    <header class="bg-indigo-600 text-white py-6 shadow">
        <div class="max-w-5xl mx-auto px-4">
            <h1 class="text-3xl font-bold">📂 Catégorie : <?= htmlspecialchars($categorie) ?></h1>
            <a href="sujet.php" class="mt-2 inline-block bg-white text-indigo-600 px-4 py-2 rounded hover:bg-gray-100 transition text-sm font-medium">⬅ Retour au forum</a>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-5xl mx-auto p-6 space-y-6">

        <?php if (count($sujets) > 0): ?>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($sujets as $sujet): ?>
                    <a href="sujet.php?id=<?= $sujet['id'] ?>" class="block bg-white p-5 rounded-xl shadow hover:shadow-md transition">
                        <h2 class="text-xl font-semibold text-indigo-700 mb-1"><?= htmlspecialchars($sujet['titre']) ?></h2>
                        <p class="text-sm text-gray-600">
                            🧑 Posté par <span class="font-medium"><?= htmlspecialchars($sujet['prenom'] . ' ' . $sujet['nom']) ?></span>
                            <br>
                            🗓️ le <?= date("d/m/Y à H:i", strtotime($sujet['date_post'])) ?>
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded-lg text-center">
                Aucun sujet validé pour cette catégorie.
            </div>
        <?php endif; ?>

    </main>

</body>
</html>
