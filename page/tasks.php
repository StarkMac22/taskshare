<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

// PAS de session_start() ici car il est déjà dans form_csrf.php

// Afficher les messages de succès ou d'erreur
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-' . $_SESSION['message_type'] . ' text-center">';
    echo htmlspecialchars($_SESSION['message']);
    echo '</div>';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les tâches de l'utilisateur connecté
$user_id = $_SESSION['user_id'];
$statut_filtre = isset($_GET['statut']) ? htmlspecialchars($_GET['statut']) : '';

// Construire la requête SQL
$query = "SELECT * FROM taches WHERE utilisateur_id = ?";
$params = [$user_id];

if (!empty($statut_filtre)) {
    $query .= " AND statut = ?";
    $params[] = $statut_filtre;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Tâches - TaskShare</title>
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

<div class="container mt-4">
    <h2 class="text-center">Mes Tâches</h2>

    <!-- Filtres -->
    <div class="d-flex justify-content-center my-3">
        <a href="tasks.php" class="btn btn-outline-primary mx-1 <?= ($statut_filtre === '') ? 'active' : '' ?>">Toutes</a>
        <a href="tasks.php?statut=Non démarrée" class="btn btn-outline-primary mx-1 <?= ($statut_filtre === 'Non démarrée') ? 'active' : '' ?>">Non démarrée</a>
        <a href="tasks.php?statut=En cours" class="btn btn-outline-primary mx-1 <?= ($statut_filtre === 'En cours') ? 'active' : '' ?>">En cours</a>
        <a href="tasks.php?statut=Terminée" class="btn btn-outline-primary mx-1 <?= ($statut_filtre === 'Terminée') ? 'active' : '' ?>">Terminée</a>
    </div>

    <!-- Liste des tâches -->
    <?php if (count($taches) > 0) : ?>
        <div class="list-group">
            <?php foreach ($taches as $tache) : ?>
                <div class="list-group-item">
                    <h5><?= htmlspecialchars($tache['titre']); ?></h5>
                    <p><?= htmlspecialchars($tache['description']); ?></p>
                    <?php
                    $badge_class = '';
                    if (trim($tache['statut']) === 'Non démarrée') {
                        $badge_class = 'bg-warning text-dark';
                    } elseif (trim($tache['statut']) === 'En cours') {
                        $badge_class = 'bg-primary';
                    } elseif (trim($tache['statut']) === 'Terminée') {
                        $badge_class = 'bg-success';
                    }
                    ?>
                    <span class="badge <?= $badge_class ?>">
                        <?= htmlspecialchars($tache['statut']); ?>
                    </span>
                    <small class="text-muted d-block mt-2">Créée le : <?= $tache['created_at']; ?></small>
                    <div class="mt-2">
                        <a href="edit_task.php?id=<?= $tache['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                        <a href="delete_task.php?id=<?= $tache['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="alert alert-info text-center">Aucune tâche trouvée.</div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="add_task.php" class="btn btn-success">Ajouter une nouvelle tâche</a>
    </div>
</div>

</body>
</html>
