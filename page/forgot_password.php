<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('../sql/DB_connection.php');
require_once('../includes/form_csrf.php');
require_once('../includes/phpmailer/src/PHPMailer.php');
require_once('../includes/phpmailer/src/Exception.php');
require_once('../includes/phpmailer/src/SMTP.php');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Vérifier si l'email existe
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {
        // Générer un token unique et sa date d'expiration
        $reset_token = bin2hex(random_bytes(32));
        $reset_token_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Stocker dans la base de données
        $stmt = $pdo->prepare("UPDATE utilisateurs SET token = ?, token_expiry = ? WHERE email = ?");
        $stmt->execute([$reset_token, $reset_token_expiry, $email]);

        // Préparer le lien de réinitialisation
        $reset_link = "http://localhost:8889/taskshare/page/reset_password.php?token=$reset_token";

        // Envoyer l'email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'kcheikh64@gmail.com'; // <- Mets ton email
            $mail->Password = 'iqxa nnjw exeq rrlc'; // <- Mets ton mot de passe ou mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('kcheikh64@gmail.com', 'TaskShare');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Réinitialisation de votre mot de passe';
            $mail->Body = "Cliquez sur ce lien pour réinitialiser votre mot de passe : <a href='$reset_link'>$reset_link</a>";

            $mail->send();
            $message = "Un email de réinitialisation a été envoyé à votre adresse.";
            $message_type = "success";
        } catch (Exception $e) {
            $message = "Erreur lors de l'envoi de l'email : {$mail->ErrorInfo}";
            $message_type = "danger";
        }
    } else {
        $message = "Aucun compte trouvé avec cet email.";
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - TaskShare</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow" style="width: 30rem;">
        <div class="card-body">
            <h2 class="text-center mb-4">Mot de passe oublié</h2>

            <?php if (!empty($message)) : ?>
                <div class="alert alert-<?= $message_type ?> text-center"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST" action="forgot_password.php">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

                <div class="mb-3">
                    <label for="email" class="form-label">Votre adresse email</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="exemple@email.com">
                </div>

                <button type="submit" class="btn btn-primary w-100">Envoyer le lien</button>
            </form>

            <div class="text-center mt-3">
                <a href="login.php">Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
