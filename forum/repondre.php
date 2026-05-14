<?php
session_start();
require_once '../config/db.php';

// Vérifier que l'utilisateur est connecté et validé
if (!isset($_SESSION['user_id']) || $_SESSION['valide'] != 1) {
    header("Location: ../utilisateurs/connexion.php");
    exit;
}

// Vérifier que les données sont envoyées
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = (int) $_POST['post_id'];
    $contenu = trim($_POST['contenu']);

    if (!empty($contenu)) {
        $stmt = $pdo->prepare("INSERT INTO forum_reponses (post_id, contenu, auteur_id, valide, date_post) 
                               VALUES (?, ?, ?, 0, NOW())");
        $stmt->execute([$post_id, $contenu, $_SESSION['user_id']]);

        // Rediriger avec message de succès
        header("Location: sujet.php?id=$post_id&msg=attente_validation");
        exit;
    } else {
        // Rediriger avec erreur si vide
        header("Location: sujet.php?id=$post_id&msg=vide");
        exit;
    }
} else {
    header("Location: ../forum/index.php");
    exit;
}
