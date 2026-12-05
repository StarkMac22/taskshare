<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

// PAS de session_start() ici car form_csrf.php le gère déjà

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirige vers la page de connexion
    exit();
}

// Vérifier si une tâche est spécifiée
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: tasks.php'); // Redirige vers la liste des tâches si aucun ID n'est fourni
    exit();
}

$tache_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Supprimer la tâche
$stmt = $pdo->prepare("DELETE FROM taches WHERE id = ? AND utilisateur_id = ?");
if ($stmt->execute([$tache_id, $user_id])) {
    // Rediriger avec un message de succès
    $_SESSION['message'] = "Tâche supprimée avec succès.";
    $_SESSION['message_type'] = "success";
} else {
    // Rediriger avec un message d'erreur
    $_SESSION['message'] = "Une erreur est survenue lors de la suppression de la tâche.";
    $_SESSION['message_type'] = "danger";
}

// Rediriger vers tasks.php dans tous les cas
header('Location: tasks.php');
exit();
?>
