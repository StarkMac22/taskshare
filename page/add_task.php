<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

// PAS de session_start() ici car il est déjà dans form_csrf.php

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirige vers la page de connexion
    exit();
}

$message = '';
$message_type = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $statut = $_POST['statut']; // Validation juste après
    $user_id = $_SESSION['user_id'];

    // Vérifier que le statut est valide
    $statuts_valides = ['Non démarrée', 'En cours', 'Terminée'];
    if (!in_array($statut, $statuts_valides)) {
        $message = "Statut invalide.";
        $message_type = "danger";
    } else {
        // Insérer la tâche dans la base de données
        $stmt = $pdo->prepare("INSERT INTO taches (utilisateur_id, titre, description, statut, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt->execute([$user_id, $titre, $description, $statut])) {
            // Rediriger directement vers tasks.php avec un message
            $_SESSION['message'] = "Tâche créée avec succès !";
            $_SESSION['message_type'] = "success";
            header('Location: tasks.php');
            exit();
        } else {
            $message = "Une erreur est survenue lors de la création de la tâche.";
            $message_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche - TaskShare</title>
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
            <h2 class="text-center mb-4">Créer une tâche</h2>

            <!-- Affichage des messages -->
            <?php if (!empty($message)) : ?>
                <div class="alert alert-<?= $message_type ?> text-center">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire de création de tâche -->
            <form action="add_task.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" class="form-control" id="titre" name="titre" placeholder="Entrez le titre de la tâche" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Entrez une description" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut" required>
                        <option value="Non démarrée">Non démarrée</option>
                        <option value="En cours">En cours</option>
                        <option value="Terminée">Terminée</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Créer la tâche</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
