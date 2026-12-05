<?php
require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');

$message = '';
$message_type = '';

// Vérification du token
if (!isset($_GET['token']) || empty($_GET['token'])) {
    $message = "Lien invalide ou expiré.";
    $message_type = "danger";
} else {
    $token = $_GET['token'];

    // Vérifier si le token existe et n'a pas expiré
    $stmt = $pdo->prepare("SELECT id, email, token_expiry FROM utilisateurs WHERE token = ?");
    $stmt->execute([$token]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur || strtotime($utilisateur['token_expiry']) < time()) {
        $message = "Lien invalide ou expiré.";
        $message_type = "danger";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'];
    $token = $_POST['token'];

    if ($nouveau_mot_de_passe !== $confirmer_mot_de_passe) {
        $message = "Les mots de passe ne correspondent pas.";
        $message_type = "danger";
    } elseif (strlen($nouveau_mot_de_passe) < 6) {
        $message = "Le mot de passe doit contenir au moins 6 caractères.";
        $message_type = "danger";
    } else {
        // Vérifier à nouveau le token
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE token = ?");
        $stmt->execute([$token]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur) {
            // Hacher et mettre à jour le mot de passe
            $mot_de_passe_hache = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ?, token = NULL, token_expiry = NULL WHERE id = ?");
            if ($update_stmt->execute([$mot_de_passe_hache, $utilisateur['id']])) {
                $_SESSION['message'] = "Votre mot de passe a été modifié avec succès. Vous pouvez vous reconnecter.";
                $_SESSION['message_type'] = "success";
                header('Location: login.php');
                exit();
            } else {
                $message = "Erreur lors de la mise à jour du mot de passe.";
                $message_type = "danger";
            }
        } else {
            $message = "Lien invalide ou expiré.";
            $message_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser le mot de passe - TaskShare</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow" style="width: 30rem;">
        <div class="card-body">
            <h2 class="text-center mb-4">Nouveau mot de passe</h2>

            <?php if (!empty($message)) : ?>
                <div class="alert alert-<?= $message_type ?> text-center"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if (isset($utilisateur) && $utilisateur) : ?>
            <form method="POST" action="reset_password.php">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token); ?>">

                <div class="mb-3">
                    <label for="nouveau_mot_de_passe" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required>
                </div>

                <div class="mb-3">
                    <label for="confirmer_mot_de_passe" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" id="confirmer_mot_de_passe" name="confirmer_mot_de_passe" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Réinitialiser</button>
            </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="login.php">Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
