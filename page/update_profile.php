<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupération des infos utilisateur
$stmt = $pdo->prepare("SELECT nom, email FROM utilisateurs WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);

    if (empty($nom) || empty($email)) {
        $error_message = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ? WHERE id = ?");
        if ($stmt->execute([$nom, $email, $_SESSION['user_id']])) {
            $success_message = "Profil mis à jour avec succès.";
            $user['nom'] = $nom;
            $user['email'] = $email;
        } else {
            $error_message = "Une erreur est survenue lors de la mise à jour.";
        }
    }
}

include('../includes/header.php');
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <!-- Menu latéral -->
            <div class="list-group">
                <div class="text-center mb-3">
                    <img src="https://via.placeholder.com/100" alt="Avatar" class="rounded-circle">
                    <h5 class="mt-2"><?= htmlspecialchars($user['nom']) ?></h5>
                </div>
                <a href="dashboard.php" class="list-group-item list-group-item-action">🏠 Accueil</a>
                <a href="update_profile.php" class="list-group-item list-group-item-action active">👤 Modifier Profil</a>
                <a href="forgot_password" class="list-group-item list-group-item-action">🔒 Changer mot de passe</a>
                <a href="logout.php" class="list-group-item list-group-item-action text-danger">🚪 Déconnexion</a>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4">Paramètres du compte</h2>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?= $success_message ?></div>
            <?php elseif ($error_message): ?>
                <div class="alert alert-danger"><?= $error_message ?></div>
            <?php endif; ?>

            <form method="POST" action="update_profile.php">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom complet</label>
                    <input type="text" class="form-control" name="nom" id="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" class="form-control" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
