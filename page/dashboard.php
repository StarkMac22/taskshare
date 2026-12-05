<?php
require_once('../sql/DB_connection.php'); 
require_once('../includes/form_csrf.php'); 


// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupérer le nom de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT nom FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // Si l'utilisateur n'existe pas en base (compte supprimé?), on le déconnecte
    header("Location: logout.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - TaskShare</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">TaskShare</a>
        <div class="d-flex">
        <a href="/taskshare/logout.php" class="btn btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow p-4">
    <div class="d-flex justify-content-center mb-4">
    <a href="update_profile.php" class="btn btn-outline-secondary mx-2">Modifier mon profil ✍🏽 👤</a>
    <a href="tasks.php" class="btn btn-success mx-2">Voir mes tâches 👀 </a>
</div>

        <h2 class="text-center mb-4">Bienvenue, <?= htmlspecialchars($user['nom']); ?> 👋</h2>

        <p class="text-center">Ceci est votre tableau de bord personnel.</p>

        <div class="text-center mt-4">
            <a href="add_task.php" class="btn btn-primary btn-lg">Ajouter une tâche </a>
        </div>
    </div>
</div>


</body>
</html>
