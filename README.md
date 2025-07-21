# Application de Playlists de Séries TV

## 1. Accès à l'Application en Ligne

L'application est entièrement fonctionnelle et hébergée sur le serveur de l'IUT. **Aucune installation n'est requise pour la consulter et la tester.**

**Vous pouvez y accéder directement via l'URL suivante :**

[https://dwarves.iut-fbleau.fr/~lalane/SAE/SAE44_2025/public/](https://dwarves.iut-fbleau.fr/~lalane/SAE/SAE44_2025/public/)

*(Note : Il est recommandé d'utiliser un navigateur moderne comme Chrome ou Firefox.)*

---

## 2. Description du Projet

Ce projet est une application web complète de type "Single Page Application" (SPA) permettant de consulter une base de données de séries télévisées et de créer des playlists personnalisées. L'application est divisée en deux parties distinctes :

1.  **Une API RESTful** développée en PHP avec le micro-framework FlightPHP, qui sert de pont entre la base de données et l'interface utilisateur.
2.  **Une interface web dynamique** développée en JavaScript avec la bibliothèque de composants Riot.js, qui consomme les données de l'API pour offrir une expérience utilisateur interactive.

Les playlists créées par les utilisateurs sont stockées localement dans le `localStorage` du navigateur, conformément aux exigences du projet.

## 3. Fonctionnalités Implémentées

### Consultation & Recherche
- **Affichage des Séries :** La page principale charge et affiche la liste complète des séries sous forme de grille de cartes visuelles.
- **Recherche en Temps Réel :** Un champ de recherche permet de filtrer dynamiquement les séries par nom au fur et à mesure de la frappe.
- **Filtre par Genre :** Un menu déroulant, peuplé dynamiquement depuis la base de données, permet de filtrer les séries par genre.
- **Filtres Simultanés :** La recherche par nom et le filtre par genre peuvent être combinés pour affiner les résultats.
- **Réinitialisation des Filtres :** Un bouton dédié permet de réinitialiser tous les filtres actifs et de revenir à la liste complète.
- **Vue Détaillée :** Un clic sur une série affiche une vue détaillée avec son résumé, ainsi que la liste de ses saisons et épisodes. Les saisons sont interactives et peuvent être dépliées pour révéler les épisodes.

### Gestion des Playlists
- **Création de Playlist :** Un panneau dédié permet de construire une "playlist en cours" en ajoutant des séries depuis la liste principale.
- **Prévention des Doublons :** L'application empêche l'ajout d'une série si elle est déjà présente dans la playlist en cours.
- **Sauvegarde Locale :** Les playlists peuvent être nommées et sauvegardées. Elles sont persistées dans le `localStorage` du navigateur.
- **Gestion Complète :** Les playlists sauvegardées peuvent être :
    - **Ouvertes :** Affiche le contenu d'une playlist dans une fenêtre modale (pop-up).
    - **Modifiées :** Charge une playlist dans l'éditeur pour ajouter ou supprimer des séries.
    - **Renommées :** Permet de changer le nom d'une playlist existante.
    - **Dupliquées :** Crée une copie d'une playlist existante.
    - **Supprimées :** Retire définitivement une playlist du `localStorage`.
- **Génération Aléatoire :** Un bouton permet de générer une playlist aléatoire de 5 séries.
- **Navigation depuis une Playlist :** Dans la fenêtre modale d'une playlist, chaque série est cliquable et renvoie directement à sa page de détail.

## 4. Technologies Utilisées

- **Backend :** PHP, Micro-framework [FlightPHP](http://flightphp.com/).
- **Frontend :** JavaScript, Bibliothèque de composants [Riot.js (v9)](https://riot.js.org/).
- **Base de Données :** MariaDB / MySQL.
- **Serveur d'Hébergement :** Apache (serveur de l'IUT).

## 5. Structure du Projet

Le projet est organisé en deux dossiers principaux pour une séparation claire des responsabilités :

-   `api/` : Contient tout le code backend.
    -   `index.php` : Le routeur de l'API, qui définit les endpoints.
    -   `model.php` : Contient toute la logique de communication avec la base de données.
-   `public/` : Contient tout le code frontend (client-side).
    -   `index.html` : Le point d'entrée de l'application.
    -   `app.js` : Le script qui initialise et monte les composants Riot.js.
    -   `style.css` : La feuille de style de l'application.
    -   `tags/` : Le répertoire contenant tous les composants Riot.js (`.riot`).

## 6. Guide d'Installation (pour un développement local)

Cette section s'adresse à un développeur souhaitant lancer le projet sur un environnement local (par exemple, avec XAMPP).

### Prérequis
- Un environnement de serveur local comme **XAMPP** doit être installé et en cours d'exécution (modules Apache et MySQL).

### Étapes d'installation

1.  **Cloner ou télécharger le projet** et le placer dans le dossier `htdocs` de votre installation XAMPP.

2.  **Configurer la Base de Données :**
    -   Via `phpMyAdmin`, créez une nouvelle base de données.
    -   Importez le fichier `database/series.sql` fourni avec le projet.

3.  **Configurer la Connexion API :**
    -   Ouvrez le fichier `api/model.php`.
    -   Modifiez les informations de connexion dans la fonction `get_db_connection()` pour correspondre à votre configuration locale.

4.  **Lancer l'Application :**
    -   Ouvrez votre navigateur web et naviguez vers l'URL du dossier `public` de votre projet (ex: `http://localhost/SAE44_2025/public/`).

## 7. Auteurs

-   Raphaël BEAU
-   Riad KARA-MOSTEFA
-   Thomas ROGNANT
-   Maxim LALANE