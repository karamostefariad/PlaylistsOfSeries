<?php
require 'flight/Flight.php';

Flight::route('GET /test-db', function() {
    $db = Flight::db();
    try {
        $result = $db->query('SELECT 1')->fetch();
        Flight::json(['status' => 'success', 'message' => 'Connexion DB OK']);
    } catch (PDOException $e) {
        Flight::json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
});

// Configuration de la connexion à la base de données
Flight::register('db', 'PDO', array(
    'mysql:host=dwarves.iut-fbleau.fr;dbname=beaur',
    'beaur', 
    'beaur' 
), function($db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Middleware pour les en-têtes CORS
Flight::before('start', function() {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Content-Type: application/json; charset=utf-8");
    
    if (Flight::request()->method == 'OPTIONS') {
        Flight::jsonp([]);
        exit;
    }
});

// Route pour la racine de l'API
Flight::route('GET /', function() {
    Flight::json([
        'api' => 'Series Playlist API',
        'version' => '1.0',
        'endpoints' => [
            '/tvshows' => 'Liste toutes les séries TV',
            '/tvshows/@id' => 'Détails d\'une série',
            '/tvshows/@id/seasons' => 'Saisons d\'une série',
            '/seasons/@id/episodes' => 'Épisodes d\'une saison',
            '/genres' => 'Liste tous les genres',
            '/tvshows/search/@query' => 'Recherche de séries'
        ]
    ]);
});

// Récupérer toutes les séries avec leurs posters
Flight::route('GET /tvshows', function() {
    $db = Flight::db();
    $query = $db->query('
        SELECT t.*, p.url as poster_url 
        FROM tvshow t
        LEFT JOIN poster p ON t.id = p.tvshow_id
        ORDER BY t.title
    ');
    Flight::json($query->fetchAll());
});

// Récupérer une série spécifique
Flight::route('GET /tvshows/@id', function($id) {
    $db = Flight::db();
    
    // Récupérer les infos de base
    $stmt = $db->prepare('
        SELECT t.*, p.url as poster_url 
        FROM tvshow t
        LEFT JOIN poster p ON t.id = p.tvshow_id
        WHERE t.id = ?
    ');
    $stmt->execute([$id]);
    $show = $stmt->fetch();
    
    if (!$show) {
        Flight::halt(404, json_encode(['error' => 'Série non trouvée']));
    }
    
    // Récupérer les genres
    $stmt = $db->prepare('
        SELECT g.id, g.name 
        FROM tvshow_genre tg
        JOIN genre g ON tg.genre_id = g.id
        WHERE tg.tvshow_id = ?
    ');
    $stmt->execute([$id]);
    $show['genres'] = $stmt->fetchAll();
    
    Flight::json($show);
});

// Récupérer les saisons d'une série
Flight::route('GET /tvshows/@id/seasons', function($id) {
    $db = Flight::db();
    $stmt = $db->prepare('
        SELECT * FROM season 
        WHERE tvshow_id = ?
        ORDER BY number
    ');
    $stmt->execute([$id]);
    Flight::json($stmt->fetchAll());
});

// Récupérer les épisodes d'une saison
Flight::route('GET /seasons/@id/episodes', function($id) {
    $db = Flight::db();
    $stmt = $db->prepare('
        SELECT * FROM episode 
        WHERE season_id = ?
        ORDER BY number
    ');
    $stmt->execute([$id]);
    Flight::json($stmt->fetchAll());
});

// Récupérer tous les genres
Flight::route('GET /genres', function() {
    $db = Flight::db();
    $query = $db->query('SELECT * FROM genre ORDER BY name');
    Flight::json($query->fetchAll());
});

// Recherche de séries
Flight::route('GET /tvshows/search/@query', function($query) {
    $db = Flight::db();
    $stmt = $db->prepare('
        SELECT t.*, p.url as poster_url 
        FROM tvshow t
        LEFT JOIN poster p ON t.id = p.tvshow_id
        WHERE t.title LIKE ?
        ORDER BY t.title
    ');
    $stmt->execute(['%' . $query . '%']);
    Flight::json($stmt->fetchAll());
});

// Gestion des erreurs 404
Flight::map('notFound', function() {
    Flight::halt(404, json_encode(['error' => 'Endpoint non trouvé']));
});

Flight::start();
?>