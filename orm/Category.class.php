<?php
    class Category {
        private int $category_id;
        private string $name;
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
        

    public static function getTopRented(PDO $pdo, int $limit = 5, int $store_id = 0): array {
        $sql = "SELECT c.name, COUNT(r.rental_id) as rental_count
                FROM category c
                JOIN film_category fc ON c.category_id = fc.category_id
                JOIN film f ON fc.film_id = f.film_id
                JOIN inventory i ON f.film_id = i.film_id
                JOIN rental r ON i.inventory_id = r.inventory_id
                WHERE 1=1 ";
        
        if ($store_id > 0) {
            $sql .= " AND i.store_id = :store_id ";
        }

        $sql .= " GROUP BY c.category_id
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

    public static function getTopRevenue(PDO $pdo, int $limit = 5, int $store_id = 0): array {
        $sql = "SELECT c.name, SUM(p.amount) as total_revenue
                FROM category c
                JOIN film_category fc ON c.category_id = fc.category_id
                JOIN film f ON fc.film_id = f.film_id
                JOIN inventory i ON f.film_id = i.film_id
                JOIN rental r ON i.inventory_id = r.inventory_id
                JOIN payment p ON r.rental_id = p.rental_id
                WHERE 1=1 ";

        if ($store_id > 0) {
            $sql .= " AND i.store_id = :store_id ";
        }

        $sql .= " GROUP BY c.category_id
                ORDER BY total_revenue DESC
                LIMIT :limit";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        if ($store_id > 0) {
            $stmt->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>