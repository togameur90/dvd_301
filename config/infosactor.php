<?php
require_once("../orm/Actor.class.php");
require_once("../orm/Film.class.php");

if (isset($_POST['action'])) {

    if ($_POST['action'] === 'add_actor') {
        $fname = $_POST['first_name'];
        $lname = $_POST['last_name'];
        
        $actor = new Actor();
        $actor->first_name = $fname;
        $actor->last_name = $lname;
        
        $pdo = PDOConnexion::getInstance();
        if ($actor->create($pdo)) {
        }
        header('Location: ../views/admins/tableaudebord.php');
        exit;
    }

    if ($_POST['action'] === 'update_actor') {
        $id = $_POST['actor_id'];
        $fname = $_POST['first_name'];
        $lname = $_POST['last_name'];
        $films = $_POST['films'] ?? [];

        $pdo = PDOConnexion::getInstance();
        Actor::update($pdo, $id, $fname, $lname);

        $pdo->exec("DELETE FROM film_actor WHERE actor_id = " . (int) $id);

        $actor = new Actor(['actor_id' => $id]);
        foreach ($films as $filmTitle) {
             if(empty(trim($filmTitle))) continue;
             $parts = explode('(', $filmTitle);
             $title = trim($parts[0]);
             $filmObj = Film::getByName($title);
             if ($filmObj) {
                 $actor->addFilm($pdo, $filmObj->film_id);
             }
        }

        header('Location: ../views/admins/tableaudebord.php');
        exit;
    }
    if ($_POST['action'] === 'delete_actor') {
        $id = $_POST['actor_id_delete'];
        $pdo = PDOConnexion::getInstance();
        $actor = new Actor(['actor_id' => $id]);
        $actor->delete($pdo);
        header('Location: ../views/admins/tableaudebord.php');
        exit;
    }
}
header('Location: ../views/admins/tableaudebord.php');
?>
