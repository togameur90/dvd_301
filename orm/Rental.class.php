<?php
require_once("PDOConnexion.class.php");

class Rental {
    public $rental_id;
    public $rental_date;
    public $inventory_id;
    public $customer_id;
    public $return_date;
    public $staff_id;
    public $last_update;

    public function __construct(array $data = []){
        if(!empty($data)){
            foreach($data as $key => $value){
                $this->$key = $value;
            }
        }
    }

    public static function create(PDO $pdo, int $inventory_id, int $customer_id, int $staff_id): int {
        $sql = "INSERT INTO rental (rental_date, inventory_id, customer_id, return_date, staff_id, last_update) 
                VALUES (NOW(), :inv_id, :cust_id, NULL, :staff_id, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':inv_id', $inventory_id, PDO::PARAM_INT);
        $stmt->bindValue(':cust_id', $customer_id, PDO::PARAM_INT);
        $stmt->bindValue(':staff_id', $staff_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return (int)$pdo->lastInsertId();
        }
        return 0;
    }

    public static function getActiveRentalsByCustomer(PDO $pdo, int $customer_id): array {
        $sql = "SELECT r.*, f.title, i.store_id 
                FROM rental r 
                JOIN inventory i ON r.inventory_id = i.inventory_id
                JOIN film f ON i.film_id = f.film_id
                WHERE r.customer_id = :cid AND r.return_date IS NULL
                ORDER BY r.rental_date DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':cid', $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getHistoryByCustomer(PDO $pdo, int $customer_id, int $limit = 10): array {
        $sql = "SELECT r.*, f.title, i.store_id 
                FROM rental r 
                JOIN inventory i ON r.inventory_id = i.inventory_id
                JOIN film f ON i.film_id = f.film_id
                WHERE r.customer_id = :cid AND r.return_date IS NOT NULL
                ORDER BY r.return_date DESC
                LIMIT :limit";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':cid', $customer_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function returnRental(PDO $pdo, int $rental_id): bool {
        $sql = "UPDATE rental SET return_date = NOW(), last_update = NOW() WHERE rental_id = :rid";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':rid', $rental_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
