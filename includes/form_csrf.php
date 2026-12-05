<!--Le fichier form_csrf.php sert à protéger ton application 
contre les attaques CSRF (Cross-Site Request Forgery)
C’est quand un utilisateur authentifié (connecté) clique 
sur un lien piégé ou soumet un formulaire malicieux sans le vouloir.
Il contient deux fonctions indispensables: 
1. generate_csrf_token()
 Elle crée un jeton unique et aléatoire (token) 
enregistré en session, et qu’on place dans chaque formulaire HTML


2. verify_csrf_token($token)
Elle vérifie que le token soumis avec le formulaire correspond bien 
à celui enregistré dans la session de l’utilisateur.-->



<!-- Cycle complet

Étape	Détail
1. Formulaire affiché	Le token est généré et inséré dans le champ caché
2. Formulaire soumis	Le token est envoyé avec les autres données
3. Vérification côté serveur	On vérifie si le token reçu est le même que celui en session
4. Si OK	Le traitement continue
5. Si FAIL	On bloque l’action = protection réussie ✅-->


<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);

}
?>

