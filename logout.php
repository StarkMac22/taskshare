<?php
// logout.php

require_once('includes/form_csrf.php'); // Démarre la session si pas encore démarrée

// Détruire toutes les variables de session
$_SESSION = [];

// Détruire la session elle-même
session_destroy();

// Rediriger vers la page de connexion avec un message de succès
header("Location: page/login.php?success=Déconnexion réussie.");
exit();
?>
