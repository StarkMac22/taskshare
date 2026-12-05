<?php
// Informations de connexion à la base de données
$host = 'localhost';
$db   = 'taskshare';
$user = 'root';
$pass = 'root'; // mot de passe par défaut sur MAMP

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;port=8889;dbname=$db;charset=utf8mb4", $user, $pass);

    // Configuration pour afficher les erreurs (à désactiver en prod)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connexion réussie !";

} catch (PDOException $e) {
    // En cas d'erreur de connexion
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}
?> 

