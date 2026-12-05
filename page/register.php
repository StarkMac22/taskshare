<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

// Rediriger si déjà connecté
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_message = "";
$success_message = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error_message = "Échec de vérification CSRF.";
    } else {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = $_POST['mot_de_passe'];
        $confirm_password = $_POST['conf_mot_de_passe'];

        if ($password !== $confirm_password) {
            $error_message = "Les mots de passe ne sont pas identiques.";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
            $stmt->execute(['email' => $email]);

            if ($stmt->fetch()) {
                $error_message = "Cet email est déjà utilisé.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $insert_stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
                if ($insert_stmt->execute([$nom, $email, $hashed_password])) {
                    $success_message = "Inscription réussie ! Vous pouvez vous connecter.";
                } else {
                    $error_message = "Une erreur est survenue. Veuillez réessayer.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="../css/bootstrap.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Inscription</h2>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?= $error_message ?></div>
                <?php elseif ($success_message): ?>
                    <div class="alert alert-success"><?= $success_message ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet</label>
                        <input type="text" name="nom" id="nom" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="conf_mot_de_passe" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="conf_mot_de_passe" id="conf_mot_de_passe" class="form-control" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">S'inscrire</button>
                        <button type="reset" class="btn btn-secondary">Effacer</button>
                    </div>
                </form>

                <p class="mt-3 text-center small">
                    En cliquant sur S'inscrire, vous acceptez nos
                    <a href="Conditions_générales.php">Conditions générales</a>,
                    <a href="Politique_de_confidentialité.php">Politique de confidentialité</a> et
                    <a href="Politique_user.php">Politique d'utilisation</a>.
                </p>

                <p class="text-center small">
                    Déjà un compte ? <a href="login.php">Connexion</a>
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>
