<?php
require 'vendor/autoload.php';

// 1. Configuration de la base de données
Flight::register('db', 'PDO', [
    'mysql:host=localhost;dbname=ma_base;charset=utf8',
    'mon_utilisateur', 
    'mon_motdepasse',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
]);

// 2. Route API JSON (sans template)
Flight::route('GET /api/utilisateurs', function() {
    $db = Flight::db();
    $stmt = $db->query('SELECT id, nom FROM utilisateurs LIMIT 10');
    Flight::json($stmt->fetchAll());
});

// 3. Route HTML directe
Flight::route('GET /utilisateurs', function() {
    $db = Flight::db();
    $stmt = $db->query('SELECT id, nom FROM utilisateurs LIMIT 10');
    $utilisateurs = $stmt->fetchAll();

    $html = '<!DOCTYPE html><html><head><title>Utilisateurs</title></head><body>';
    $html .= '<h1>Liste des utilisateurs</h1><ul>';
    
    foreach($utilisateurs as $user) {
        $html .= '<li>#' . htmlspecialchars($user['id']) . ' ' . htmlspecialchars($user['nom']) . '</li>';
    }
    
    $html .= '</ul></body></html>';
    
    Flight::response()->write($html);
});

// 4. Route avec vue PHP séparée
Flight::route('GET /articles', function() {
    $db = Flight::db();
    $stmt = $db->query('SELECT * FROM articles ORDER BY date_creation DESC LIMIT 5');
    Flight::render('articles.php', ['articles' => $stmt->fetchAll()]);
});

// 5. Gestion des erreurs
Flight::map('error', function(Exception $e) {
    // Log l'erreur si nécessaire
    error_log($e->getMessage());
    
    // Retourne une réponse JSON en cas d'erreur
    Flight::json([
        'error' => 'Une erreur est survenue',
        'message' => $e->getMessage()
    ], 500);
});

Flight::start();