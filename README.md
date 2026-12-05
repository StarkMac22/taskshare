#  Projet de Fin de Module – Application de Gestion de Tâches

## Description

Cette application web permet aux utilisateurs de gérer leurs tâches de manière sécurisée.  
Elle inclut un système d’authentification, un tableau de bord interactif, et des fonctionnalités pour organiser et suivre l’évolution des tâches.

---

## Fonctionnalités principales

### Gestion des utilisateurs
- Inscription avec email et mot de passe sécurisé (haché)
- Connexion avec authentification
- Récupération de mot de passe par email (simulation locale)
- Modification du profil

### Gestion des tâches
- Création de tâche avec titre, description et statut
- Modification des détails d’une tâche
- Suppression sécurisée d’une tâche
- Filtrage des tâches par statut : `Non démarrée`, `En cours`, `Terminée`

---

## Sécurité

- Protection XSS : Nettoyage des entrées utilisateur
- Protection contre les injections SQL : Requêtes préparées avec PDO
- Protection CSRF : Jetons de sécurité dans les formulaires
- HTTPS : À configurer en environnement de production

---

## Technologies utilisées

- **Frontend** : HTML, CSS
- **Backend** : PHP
- **Base de données** : MySQL
- **Environnement local** : MAMP
- **Éditeur** : Visual Studio Code

---

## Auteurs

Projet réalisé par **Yan** et **Kane**, dans le cadre du module **protectionou de l'information**.
