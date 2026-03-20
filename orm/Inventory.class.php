<?php
    class Inventory {
        private int $inventory_id;
        private int $film_id;
        private int $store_id;
        private string $last_update;

        public function __construct(array $arguments = array()){
            if(!empty($arguments)){
                foreach($arguments as $property=>$argument){
                    $this->{$property}=$argument;
                }
            }
        }
        
        public function __get(string $name) {
            return $this->$name;
        }

        public function __set(string $name, $value) {
            $this->$name = $value;
        }
        


    public static function getStockOverview(PDO $pdo, int $limit = 50, int $offset = 0, string $search = '', int $store_id = 0): array {
        $sql = "SELECT f.film_id, f.title, 
                       COUNT(i.inventory_id) as total_copies,
                       SUM(CASE WHEN r.rental_id IS NOT NULL AND r.return_date IS NULL THEN 1 ELSE 0 END) as rented_copies,
                       SUM(CASE WHEN i.store_id = 1 AND (r.rental_id IS NULL OR r.return_date IS NOT NULL) THEN 1 ELSE 0 END) as store1_available,
                       SUM(CASE WHEN i.store_id = 2 AND (r.rental_id IS NULL OR r.return_date IS NOT NULL) THEN 1 ELSE 0 END) as store2_available
                FROM inventory i
                JOIN film f ON i.film_id = f.film_id
                LEFT JOIN rental r ON i.inventory_id = r.inventory_id AND r.return_date IS NULL
                WHERE 1=1 ";
        
        if (!empty($search)) {
            $sql .= " AND f.title LIKE :search ";
        }

        if ($store_id > 0) {
            $sql .= " AND i.store_id = :store_id ";
        }

        $sql .= " GROUP BY i.film_id 
                  ORDER BY f.title ASC 
                  LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        if (!empty($search)) {
            $stmt->bindValue(':search', '%'.$search.'%');
        }
        if ($store_id > 0) {
            $stmt->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countStockOverview(PDO $pdo, string $search = '', int $store_id = 0): int {
        $sql = "SELECT COUNT(DISTINCT i.film_id)
                FROM inventory i
                JOIN film f ON i.film_id = f.film_id
                WHERE 1=1 ";
        
        $params = [];
        if (!empty($search)) {
            $sql .= " AND f.title LIKE :search ";
            $params[':search'] = '%'.$search.'%';
        }
        if ($store_id > 0) {
            $sql .= " AND i.store_id = :store_id ";
            $params[':store_id'] = $store_id;
        }

        $stmt = $pdo->prepare($sql);
        foreach($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        
        return (int)$stmt->fetchColumn();
    }

    public static function getDetailedByFilm(PDO $pdo, int $film_id): array {
        $sql = "SELECT i.inventory_id, i.store_id, a.address as store_address, ci.city as store_city,
                       CASE WHEN r.rental_id IS NOT NULL AND r.return_date IS NULL THEN 1 ELSE 0 END as is_rented,
                       c.first_name, c.last_name, c.email
                FROM inventory i
                JOIN store s ON i.store_id = s.store_id
                JOIN address a ON s.address_id = a.address_id
                JOIN city ci ON a.city_id = ci.city_id
                LEFT JOIN rental r ON i.inventory_id = r.inventory_id AND r.return_date IS NULL
                LEFT JOIN customer c ON r.customer_id = c.customer_id
                WHERE i.film_id = :fid
                ORDER BY i.store_id ASC, i.inventory_id ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fid', $film_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function getAll(PDO $pdo, int $limit = 50, int $offset = 0): array {
        $sql = "SELECT i.*, f.title as film_title 
                FROM inventory i
                JOIN film f ON i.film_id = f.film_id
                ORDER BY i.inventory_id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $inv = new Inventory($row);
            $inv->film_title = $row['film_title']; 
            $results[] = $inv;
        }
        return $results;
    }

    public static function getById(PDO $pdo, int $id): ?Inventory {
        $sql = "SELECT * FROM inventory WHERE inventory_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Inventory($row) : null;
    }

    public function create(PDO $pdo): bool {
        $sql = "INSERT INTO inventory (film_id, store_id, last_update) VALUES (:fid, :sid, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fid', $this->film_id, PDO::PARAM_INT);
        $stmt->bindValue(':sid', $this->store_id, PDO::PARAM_INT);
        
        if($stmt->execute()){
            $this->inventory_id = $pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public function update(PDO $pdo): bool {
        $sql = "UPDATE inventory SET film_id = :fid, store_id = :sid, last_update = NOW() WHERE inventory_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':fid', $this->film_id, PDO::PARAM_INT);
        $stmt->bindValue(':sid', $this->store_id, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->inventory_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(PDO $pdo): bool {
        try {
            $pdo->beginTransaction();

            $sqlRent = "DELETE FROM rental WHERE inventory_id = :id";
            $stmtRent = $pdo->prepare($sqlRent);
            $stmtRent->bindValue(':id', $this->inventory_id, PDO::PARAM_INT);
            $stmtRent->execute();

            $sql = "DELETE FROM inventory WHERE inventory_id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $this->inventory_id, PDO::PARAM_INT);
            $stmt->execute();

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            return false;
        }
    }
}
?>