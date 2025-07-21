<?php

/**
 * Établit et retourne une connexion à la base de données.
 * @return PDO L'objet de connexion PDO.
 */
function get_db_connection() {
    // Remplacez par vos informations de connexion si elles sont différentes.
    $db_host = 'dwarves.iut-fbleau.fr';
    $db_name = 'beaur';
    $db_user = 'beaur';
    $db_pass = 'beaur';

    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        // En cas d'erreur de connexion, on arrête tout.
        die("Erreur fatale de connexion à la base de données : " . $e->getMessage());
    }
}

/**
 * Récupère les données binaires d'un poster.
 * @param int $id L'ID du poster.
 * @return mixed Les données de l'image ou false si non trouvé.
 */
function getPosterById($id) {
    $db = get_db_connection();
    $stmt = $db->prepare("SELECT jpeg FROM poster WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
}

/**
 * Récupère la liste de toutes les séries TV, genres inclus.
 * @param string $baseUrl L'URL de base pour construire les URLs des posters.
 * @return array La liste des séries.
 */
function getAllTvShows($baseUrl) {
    $db = get_db_connection();
    $query = $db->query("
        SELECT 
            t.id, 
            t.name, 
            t.overview, 
            t.posterId,
            CONCAT('$baseUrl', '/posters/', t.posterId) as poster_url,
            GROUP_CONCAT(g.name SEPARATOR ', ') as genres
        FROM tvshow t
        LEFT JOIN tvshow_genre tg ON t.id = tg.tvShowId
        LEFT JOIN genre g ON tg.genreId = g.id
        GROUP BY t.id
        ORDER BY t.name
    ");
    return $query->fetchAll();
}

/**
 * Récupère les détails d'une série TV spécifique, genres inclus.
 * @param int $id L'ID de la série.
 * @param string $baseUrl L'URL de base pour construire l'URL du poster.
 * @return mixed Un tableau avec les détails de la série ou false si non trouvée.
 */
function getTvShowById($id, $baseUrl) {
    $db = get_db_connection();
    $stmt = $db->prepare("
        SELECT id, name, originalName, overview, homepage, posterId,
               CONCAT('$baseUrl', '/posters/', posterId) as poster_url
        FROM tvshow
        WHERE id = ?
    ");
    $stmt->execute([$id]);
    $show = $stmt->fetch();

    if ($show) {
        $stmt_genres = $db->prepare("
            SELECT g.id, g.name 
            FROM tvshow_genre tg
            JOIN genre g ON tg.genreId = g.id
            WHERE tg.tvShowId = ?
        ");
        $stmt_genres->execute([$id]);
        $show['genres'] = $stmt_genres->fetchAll();
    }
    return $show;
}

/**
 * Récupère toutes les saisons pour une série donnée.
 * @param int $id L'ID de la série.
 * @return array La liste des saisons.
 */
function getSeasonsForShow($id) {
    $db = get_db_connection();
    $stmt = $db->prepare('SELECT * FROM season WHERE tvShowId = ? ORDER BY seasonNumber ASC');
    $stmt->execute([$id]);
    return $stmt->fetchAll();
}

/**
 * Récupère tous les épisodes pour une saison donnée.
 * @param int $id L'ID de la saison.
 * @return array La liste des épisodes.
 */
function getEpisodesForSeason($id) {
    $db = get_db_connection();
    $stmt = $db->prepare('SELECT * FROM episode WHERE seasonId = ? ORDER BY episodeNumber');
    $stmt->execute([$id]);
    return $stmt->fetchAll();
}

/**
 * Récupère la liste de tous les genres.
 * @return array La liste des genres.
 */
function getAllGenres() {
    $db = get_db_connection();
    $query = $db->query('SELECT * FROM genre ORDER BY name');
    return $query->fetchAll();
}

/**
 * Recherche des séries par leur nom.
 * @param string $query Le terme de recherche.
 * @param string $baseUrl L'URL de base pour construire les URLs des posters.
 * @return array La liste des séries correspondantes.
 */
function searchTvShows($query, $baseUrl) {
    $db = get_db_connection();
    $stmt = $db->prepare("
        SELECT id, name, posterId,
               CONCAT('$baseUrl', '/posters/', posterId) as poster_url
        FROM tvshow
        WHERE name LIKE ?
        ORDER BY name
    ");
    $stmt->execute(['%' . $query . '%']);
    return $stmt->fetchAll();
}