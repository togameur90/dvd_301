<?php
require_once("PDOConnexion.class.php");
class Film
{
    public $film_id;
    public $title;
    public $description;
    public $release_year;
    public $language_id;
    public $original_language_id;
    public $rental_duration;
    public $rental_rate;
    public $length;
    public $replacement_cost;
    public $rating;
    public $special_features;
    public $last_update;

    public $category_name;
    public $language_name;
    public $actors_list;

    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                $this->$key = $value;
            }
        }
    }

    public static function getAll(PDO $pdo, array $filters = [], int $limit = 12, int $offset = 0): array
    {

        $sql = "SELECT f.*, 
               ANY_VALUE(c.name) AS category_name, 
               ANY_VALUE(l.name) AS language_name,
               GROUP_CONCAT(DISTINCT CONCAT(a.first_name, ' ', a.last_name) SEPARATOR ', ') AS actors_list
        FROM film f
        LEFT JOIN film_category fc ON f.film_id = fc.film_id
        LEFT JOIN category c ON fc.category_id = c.category_id
        LEFT JOIN language l ON f.language_id = l.language_id
        LEFT JOIN film_actor fa ON f.film_id = fa.film_id
        LEFT JOIN actor a ON fa.actor_id = a.actor_id";


        if (!empty($filters['store_id'])) {
            $sql .= " JOIN inventory i ON f.film_id = i.film_id";
        }

        $conditions = [];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "f.title LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['category'])) {
            $conditions[] = "c.name = :category";
            $params[':category'] = $filters['category'];
        }
        if (!empty($filters['language'])) {
            $conditions[] = "l.name = :language";
            $params[':language'] = $filters['language'];
        }

        if (!empty($filters['year'])) {
            $conditions[] = "f.release_year = :year";
            $params[':year'] = $filters['year'];
        }

        if (!empty($filters['actor'])) {
            $conditions[] = "CONCAT(a.first_name, ' ', a.last_name) LIKE :actor";
            $params[':actor'] = '%' . $filters['actor'] . '%';
        }

        if (!empty($filters['store_id'])) {
            $conditions[] = "i.store_id = :store_id";
            $params[':store_id'] = $filters['store_id'];
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " GROUP BY f.film_id";

        $sort = $filters['sort'] ?? 'title_asc';
        if ($sort == 'price_asc')
            $sql .= " ORDER BY f.rental_rate ASC";
        elseif ($sort == 'price_desc')
            $sql .= " ORDER BY f.rental_rate DESC";
        elseif ($sort == 'title_desc')
            $sql .= " ORDER BY f.title DESC";
        else
            $sql .= " ORDER BY f.title ASC";

        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $films = [];
        foreach ($results as $row) {
            $films[] = new Film($row);
        }

        return $films;
    }

    public static function countAll(PDO $pdo, array $filters = []): int
    {
        $sql = "SELECT COUNT(DISTINCT f.film_id) FROM film f
                LEFT JOIN film_category fc ON f.film_id = fc.film_id
                LEFT JOIN category c ON fc.category_id = c.category_id
                LEFT JOIN language l ON f.language_id = l.language_id
                LEFT JOIN film_actor fa ON f.film_id = fa.film_id
                LEFT JOIN actor a ON fa.actor_id = a.actor_id";

        if (!empty($filters['store_id'])) {
            $sql .= " JOIN inventory i ON f.film_id = i.film_id";
        }

        $conditions = [];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "f.title LIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['category'])) {
            $conditions[] = "c.name = :category";
            $params[':category'] = $filters['category'];
        }
        if (!empty($filters['language'])) {
            $conditions[] = "l.name = :language";
            $params[':language'] = $filters['language'];
        }

        if (!empty($filters['year'])) {
            $conditions[] = "f.release_year = :year";
            $params[':year'] = $filters['year'];
        }

        if (!empty($filters['actor'])) {
            $conditions[] = "CONCAT(a.first_name, ' ', a.last_name) LIKE :actor";
            $params[':actor'] = '%' . $filters['actor'] . '%';
        }

        if (!empty($filters['store_id'])) {
            $conditions[] = "i.store_id = :store_id";
            $params[':store_id'] = $filters['store_id'];
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function getAllCategories(PDO $pdo): array
    {
        $stmt = $pdo->query("SELECT name FROM category ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getAllLanguages(PDO $pdo): array
    {
        $stmt = $pdo->query("SELECT name FROM language ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getById(PDO $pdo, int $id): ?Film
    {
        $sql = "SELECT f.*, 
               ANY_VALUE(c.name) AS category_name, 
               ANY_VALUE(l.name) AS language_name,
               GROUP_CONCAT(CONCAT(a.first_name, ' ', a.last_name) SEPARATOR ', ') AS actors_list
        FROM film f
        LEFT JOIN film_category fc ON f.film_id = fc.film_id
        LEFT JOIN category c ON fc.category_id = c.category_id
        LEFT JOIN language l ON f.language_id = l.language_id
        LEFT JOIN film_actor fa ON f.film_id = fa.film_id
        LEFT JOIN actor a ON fa.actor_id = a.actor_id
        WHERE f.film_id = :id
        GROUP BY f.film_id";


        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Film($row);
        } else {
            return null;
        }
    }

    public static function getTopRentedWithRevenue(PDO $pdo, int $limit = 10, int $store_id = 0): array
    {
        $sql = "SELECT f.film_id, f.title, f.rental_rate, 
                       COUNT(r.rental_id) as rental_count,
                       SUM(p.amount) as total_revenue
                FROM film f
                JOIN inventory i ON f.film_id = i.film_id
                JOIN rental r ON i.inventory_id = r.inventory_id
                LEFT JOIN payment p ON r.rental_id = p.rental_id
                WHERE 1=1 "; 

        if ($store_id > 0) {
            $sql .= " AND i.store_id = :store_id ";
        }

        $sql .= " GROUP BY f.film_id
                ORDER BY rental_count DESC
                LIMIT :limit";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        if ($store_id > 0) {
            $stmt->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(PDO $pdo): bool
    {
        $this->language_id = $this->language_id ?? 1;
        $this->rental_duration = $this->rental_duration ?? 3;
        $this->rental_rate = $this->rental_rate ?? 4.99;
        $this->replacement_cost = $this->replacement_cost ?? 19.99;
        $this->rating = $this->rating ?? 'G';

        $sql = "INSERT INTO film (title, description, release_year, language_id, rental_duration, rental_rate, length, replacement_cost, rating, last_update) 
                VALUES (:title, :desc, :year, :lang, :dur, :rate, :len, :cost, :rating, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':title', $this->title);
        $stmt->bindValue(':desc', $this->description);
        $stmt->bindValue(':year', $this->release_year);
        $stmt->bindValue(':lang', $this->language_id, PDO::PARAM_INT);
        $stmt->bindValue(':dur', $this->rental_duration, PDO::PARAM_INT);
        $stmt->bindValue(':rate', $this->rental_rate);
        $stmt->bindValue(':len', $this->length, PDO::PARAM_INT);
        $stmt->bindValue(':cost', $this->replacement_cost);
        $stmt->bindValue(':rating', $this->rating);

        if ($stmt->execute()) {
            $this->film_id = $pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public static function update($film_id, $title, $release_year, $language_id, $length, $rating, $rental_duration, $rental_rate, $replacement_cost, $special_features, $description)
    {
        $pdo = PDOConnexion::getInstance();
        $sql = "UPDATE film SET title = :title, description = :desc, release_year = :year, language_id = :lang, 
                rental_duration = :dur, rental_rate = :rate, length = :len, replacement_cost = :cost, special_features = :features, rating = :rating, last_update = NOW() 
                WHERE film_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $film_id, PDO::PARAM_INT);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':desc', $description);
        $stmt->bindValue(':year', $release_year);
        $stmt->bindValue(':lang', $language_id, PDO::PARAM_INT);
        $stmt->bindValue(':dur', $rental_duration, PDO::PARAM_INT);
        $stmt->bindValue(':rate', $rental_rate);
        $stmt->bindValue(':len', $length, PDO::PARAM_INT);
        $stmt->bindValue(':cost', $replacement_cost);
        $stmt->bindValue(':features', $special_features);
        $stmt->bindValue(':rating', $rating);
        return $stmt->execute();
    }

    public function delete(PDO $pdo): bool
    {
        $pdo->exec("DELETE FROM film_actor WHERE film_id = " . (int) $this->film_id);
        $pdo->exec("DELETE FROM film_category WHERE film_id = " . (int) $this->film_id);

        $sql = "DELETE FROM film WHERE film_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $this->film_id, PDO::PARAM_INT);
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function addActor(PDO $pdo, int $actor_id): bool
    {
        $sql = "INSERT INTO film_actor (film_id, actor_id, last_update) VALUES (:fid, :aid, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fid', $this->film_id, PDO::PARAM_INT);
        $stmt->bindValue(':aid', $actor_id, PDO::PARAM_INT);
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function removeActor(PDO $pdo, int $actor_id): bool
    {
        $sql = "DELETE FROM film_actor WHERE film_id = :fid AND actor_id = :aid";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fid', $this->film_id, PDO::PARAM_INT);
        $stmt->bindValue(':aid', $actor_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public static function getByName(string $name)
    {
        $pdo = PDOConnexion::getInstance();
        $sql = "SELECT film_id, title, description, release_year, language_id, original_language_id, rental_duration, rental_rate, length, replacement_cost, rating, special_features, last_update FROM film WHERE title=:title";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":title", $name, PDO::PARAM_STR);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Film');
        $stmt->execute();
        return $stmt->fetch();
    }
    public static function searchLike(string $query): array
    {
        $pdo = PDOConnexion::getInstance();
        $sql = "SELECT film_id, title, release_year FROM film 
                WHERE title LIKE :q 
                LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%' . $query . '%');
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Film');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getActors(PDO $pdo): array
    {
        $sql = "SELECT a.* FROM actor a
                JOIN film_actor fa ON a.actor_id = fa.actor_id
                WHERE fa.film_id = :id
                ORDER BY a.last_name, a.first_name";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $this->film_id, PDO::PARAM_INT);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Actor');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}