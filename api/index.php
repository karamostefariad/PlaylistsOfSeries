<?php
// On charge les dépendances
require 'core-master/flight/Flight.php';
require 'model.php';

// --- Middleware pour les en-têtes CORS ---
Flight::before('start', function() {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    
    // On ne met le content-type JSON que si la route n'est pas celle d'une image
    if (strpos(Flight::request()->url, '/posters/') === false) {
        header("Content-Type: application/json; charset=utf-8");
    }
    
    if (Flight::request()->method == 'OPTIONS') {
        Flight::jsonp([]);
        exit;
    }
});

// --- Définition des Routes ---

// Route pour afficher une image de poster
Flight::route('GET /posters/@id', function($id){
    $imageData = getPosterById($id);
    if ($imageData) {
        header('Content-Type: image/jpeg');
        echo $imageData;
    } else {
        Flight::notFound();
    }
});

// Route pour récupérer toutes les séries
Flight::route('GET /tvshows', function() {
    $baseUrl = Flight::get('flight.base_url');
    $shows = getAllTvShows($baseUrl);
    Flight::json($shows);
});

// Route pour récupérer une série spécifique
Flight::route('GET /tvshows/@id', function($id) {
    $baseUrl = Flight::get('flight.base_url');
    $show = getTvShowById($id, $baseUrl);
    if ($show) {
        Flight::json($show);
    } else {
        Flight::notFound();
    }
});

// Route pour récupérer les saisons d'une série
Flight::route('GET /tvshows/@id/seasons', function($id) {
    $seasons = getSeasonsForShow($id);
    Flight::json($seasons);
});

// Route pour récupérer les épisodes d'une saison
Flight::route('GET /seasons/@id/episodes', function($id) {
    $episodes = getEpisodesForSeason($id);
    Flight::json($episodes);
});

// Route pour récupérer tous les genres
Flight::route('GET /genres', function() {
    $genres = getAllGenres();
    Flight::json($genres);
});

// Route pour la recherche de séries
Flight::route('GET /tvshows/search/@query', function($query) {
    $baseUrl = Flight::get('flight.base_url');
    $shows = searchTvShows($query, $baseUrl);
    Flight::json($shows);
});

// --- Gestion des Erreurs ---
Flight::map('notFound', function() {
    Flight::halt(404, json_encode(['error' => 'Endpoint non trouvé ou ressource inexistante.']));
});

// On démarre le routeur Flight
Flight::start();