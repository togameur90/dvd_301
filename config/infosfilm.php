<?php
require_once("../orm/Film.class.php");
if (isset($_POST['film_id']) || isset($_POST['title']) || isset($_POST['release_year']) || isset($_POST['language_id']) || isset($_POST['length']) || isset($_POST['rating']) || isset($_POST['rental_duration']) || isset($_POST['rental_rate']) || isset($_POST['replacement_cost']) || isset($_POST['special_features']) || isset($_POST['description'])) {
    $film_id = $_POST['film_id'];
    $title = $_POST['title'];
    $release_year = $_POST['release_year'];
    $language_id = $_POST['language_id'];
    $length = $_POST['length'];
    $rating = $_POST['rating'];
    $rental_duration = $_POST['rental_duration'];
    $rental_rate = $_POST['rental_rate'];
    $replacement_cost = $_POST['replacement_cost'];
    $special_features = $_POST['special_features'];
    $description = $_POST['description'];
    
    $authors = $_POST['authors'] ?? [];

    $insert = Film::update($film_id, $title, $release_year, $language_id, $length, $rating, $rental_duration, $rental_rate, $replacement_cost, $special_features, $description);
    
    $pdo = PDOConnexion::getInstance();
    $film = new Film(['film_id' => $film_id]);

    $pdo->exec("DELETE FROM film_actor WHERE film_id = " . (int) $film_id);

    require_once("../orm/Actor.class.php");
    foreach ($authors as $authorName) {
        $authorName = trim($authorName);
        if (empty($authorName)) continue;
        
        $parts = explode(' ', $authorName, 2);
        $fname = $parts[0];
        $lname = $parts[1] ?? 'Unknown';

        $actor = Actor::getByName($pdo, $fname, $lname);
        if (!$actor) {
            $actor = new Actor();
            $actor->first_name = $fname;
            $actor->last_name = $lname;
            $actor->create($pdo);
        }
        
        if ($actor->actor_id) {
            $film->addActor($pdo, $actor->actor_id);
        }
    }

    header('Location: ../views/admins/tableaudebord.php');
} else {
    header('Location: tableaudebord.php');
}
?>