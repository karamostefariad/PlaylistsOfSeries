<?php
// Configuration de la connexion à votre base de données
Flight::register('db', 'PDO', array(
    'mysql:host=dwarves.iut-fbleau.fr;dbname=beaur',
    'beaur', // votre nom d'utilisateur
    'beaur' // votre mot de passe
), function($db){
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
});