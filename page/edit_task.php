<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

// PAS de session_start() ici car déjà dans form_csrf.php

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirige vers la page de connexion
    exit();
}

$message = '';
$message_type = '';

// Vérifier si une tâche est spécifiée
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: tasks.php'); // Redirige vers la liste des tâches si aucun ID n'est fourni
    exit();
}

$tache_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Récupérer les données de la tâche
$stmt = $pdo->prepare("SELECT * FROM taches WHERE id = ? AND utilisateur_id = ?");
$stmt->execute([$tache_id, $user_id]);
$tache = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tache) {
    header('Location: tasks.php'); // Redirige si la tâche n'existe pas ou n'appartient pas à l'utilisateur
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $statut = $_POST['statut']; // Vérifié juste après

    // Vérifier que le statut est valide
    $statuts_valides = ['Non démarrée', 'En cours', 'Terminée'];
    if (!in_array($statut, $statuts_valides)) {
        $message = "Statut invalide.";
        $message_type = "danger";
    } else {
        // Mettre à jour la tâche dans la base de données
        $stmt = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ? WHERE id = ? AND utilisateur_id = ?");
        if ($stmt->execute([$titre, $description, $statut, $tache_id, $user_id])) {
            // Stocker un message de succès dans la session
            $_SESSION['message'] = "Tâche mise à jour avec succès !";
            $_SESSION['message_type'] = "success";
        
            // Rediriger vers tasks.php
            header('Location: tasks.php');
            exit();
        } else {
            $message = "Une erreur est survenue lors de la mise à jour de la tâche.";
            $message_type = "danger";
        }
        
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une tâche - TaskShare</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">TaskShare</a>
        <div class="d-flex">
            <a href="../logout.php" class="btn btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg" style="width: 30rem;">
        <div class="card-body">
            <h2 class="text-center mb-4">Modifier une tâche</h2>

            <!-- Affichage des messages -->
            <?php if (!empty($message)) : ?>
                <div class="alert alert-<?= $message_type ?> text-center">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire de modification de tâche -->
            <form action="edit_task.php?id=<?= $tache_id ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($tache['titre']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($tache['description']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut" required>
                        <option value="Non démarrée" <?= ($tache['statut'] === 'Non démarrée') ? 'selected' : '' ?>>Non démarrée</option>
                        <option value="En cours" <?= ($tache['statut'] === 'En cours') ? 'selected' : '' ?>>En cours</option>
                        <option value="Terminée" <?= ($tache['statut'] === 'Terminée') ? 'selected' : '' ?>>Terminée</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
