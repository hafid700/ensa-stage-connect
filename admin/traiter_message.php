<?php
session_start();
require_once '../config/db.php';

// Vérification d'accès admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Vérification des données envoyées
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && in_array($type, ['sujet', 'reponse']) && in_array($action, ['valider', 'supprimer'])) {
        if ($type === 'sujet') {
            if ($action === 'valider') {
                $stmt = $pdo->prepare("UPDATE forum_posts SET valide = 1 WHERE id = ?");
            } else { // supprimer
                $stmt = $pdo->prepare("DELETE FROM forum_posts WHERE id = ?");
            }
        } elseif ($type === 'reponse') {
            if ($action === 'valider') {
                $stmt = $pdo->prepare("UPDATE forum_reponses SET valide = 1 WHERE id = ?");
            } else { // supprimer
                $stmt = $pdo->prepare("DELETE FROM forum_reponses WHERE id = ?");
            }
        }

        $stmt->execute([$id]);
    }
}

// Retour à la page de validation
header('Location: valider_forum.php');
exit;
