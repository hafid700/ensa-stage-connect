<?php
session_start();
require_once '../config/db.php';

// Vérifier que l'utilisateur est connecté et validé
if (!isset($_SESSION['user_id']) || $_SESSION['valide'] != 1) {
    header("Location: ../utilisateurs/connexion.php");
    exit;
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categorie = trim($_POST['categorie']);
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);

    // Vérifier que les champs ne sont pas vides
    if (!empty($categorie) && !empty($titre) && !empty($contenu)) {
        $stmt = $pdo->prepare("INSERT INTO forum_posts (titre, contenu, auteur_id, valide, categorie, date_post)
                               VALUES (?, ?, ?, 0, ?, NOW())");
        $stmt->execute([$titre, $contenu, $_SESSION['user_id'], $categorie]);

        header("Location: index.php?msg=sujet_attente");
        exit;
    } else {
        header("Location: nouveau_sujet.php?msg=champs_vides");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
