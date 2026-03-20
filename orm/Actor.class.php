<?php
require_once("PDOConnexion.class.php");

class Actor {
    public $actor_id;
    public $first_name;
    public $last_name;
    public $last_update;

    public function __construct(array $arguments = array()){
        if(!empty($arguments)){
            foreach($arguments as $property=>$argument){
                if (property_exists($this, $property)) {
                    $this->$property=$argument;
                }
            }
        }
    }
    
    public static function getAll(PDO $pdo): array {
        $stmt = $pdo->query("SELECT * FROM actor ORDER BY last_name, first_name");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Actor');
    }

    public static function getByName(PDO $pdo, string $firstName, string $lastName): ?Actor {
        $sql = "SELECT * FROM actor WHERE first_name = :fname AND last_name = :lname";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fname', $firstName);
        $stmt->bindValue(':lname', $lastName);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Actor');
        if ($stmt->execute()) {
             $result = $stmt->fetch();
             return $result ?: null;
        }
        return null;
    }

    public function create(PDO $pdo): bool {
        $sql = "INSERT INTO actor (first_name, last_name, last_update) VALUES (:fname, :lname, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fname', $this->first_name);
        $stmt->bindValue(':lname', $this->last_name);
        if ($stmt->execute()) {
            $this->actor_id = $pdo->lastInsertId();
            return true;
        }
        return false;
    }
    public static function getById(PDO $pdo, int $id): ?Actor {
        $sql = "SELECT * FROM actor WHERE actor_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Actor');
        if ($stmt->execute()) {
             $result = $stmt->fetch();
             return $result ?: null;
        }
        return null;
    }

    public static function update(PDO $pdo, int $id, string $first_name, string $last_name): bool {
        $sql = "UPDATE actor SET first_name = :fname, last_name = :lname, last_update = NOW() WHERE actor_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':fname', $first_name);
        $stmt->bindValue(':lname', $last_name);
        return $stmt->execute();
    }

    public function delete(PDO $pdo): bool {
        $pdo->exec("DELETE FROM film_actor WHERE actor_id = " . (int) $this->actor_id);
        
        $sql = "DELETE FROM actor WHERE actor_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $this->actor_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getFilms(PDO $pdo): array {
        $sql = "SELECT f.* FROM film f
                JOIN film_actor fa ON f.film_id = fa.film_id
                WHERE fa.actor_id = :id
                ORDER BY f.title";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $this->actor_id, PDO::PARAM_INT);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Film');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addFilm(PDO $pdo, int $film_id): bool {
        $sql = "INSERT IGNORE INTO film_actor (actor_id, film_id, last_update) VALUES (:aid, :fid, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':aid', $this->actor_id, PDO::PARAM_INT);
        $stmt->bindValue(':fid', $film_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public static function searchLike(string $query): array {
        $pdo = PDOConnexion::getInstance(); 
        $sql = "SELECT actor_id, first_name, last_name FROM actor 
                WHERE first_name LIKE :q OR last_name LIKE :q 
                LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%' . $query . '%');
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Actor');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}