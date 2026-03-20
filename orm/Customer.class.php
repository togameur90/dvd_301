<?php
require_once("PDOConnexion.class.php");

class Customer {
    private int $customer_id;
    private int $store_id;
    private string $first_name;
    private string $last_name;
    private string $email;
    private int $address_id;
    private int $active;
    private string $create_date;
    private string $last_update;

    public function __construct(array $arguments = array()){
        if(!empty($arguments)){
            foreach($arguments as $property=>$argument){
                if(property_exists($this, $property)) {
                    $this->{$property}=$argument;
                }
            }
        }
    }
    
    public function __get(string $name) {
        return $this->$name;
    }
    
    public function __isset($name) {
        return isset($this->$name);
    }

    public static function search(string $email) {
        $pdo = PDOConnexion::getInstance(); 
        $sql = "SELECT customer_id, store_id, first_name, last_name, email, address_id, active, create_date, last_update FROM customer WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->setFetchMode(PDO::FETCH_CLASS , 'Customer');
        $stmt->execute();
        return $stmt->fetch(); 
    }

    public static function historique($email){
        $pdo = PDOConnexion::getInstance(); 
        $sql = "SELECT f.title, r.rental_date, r.return_date, p.amount 
                FROM customer AS c 
                JOIN rental AS r ON c.customer_id = r.customer_id 
                JOIN inventory AS i ON r.inventory_id = i.inventory_id 
                JOIN film AS f ON i.film_id = f.film_id 
                LEFT JOIN payment p ON r.rental_id = p.rental_id
                WHERE c.email = :email 
                ORDER BY r.rental_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function getFullAddress() {
        $pdo = PDOConnexion::getInstance();
        $sql = "SELECT a.address, a.district, a.postal_code, a.phone, ci.city, co.country
                FROM address a
                JOIN city ci ON a.city_id = ci.city_id
                JOIN country co ON ci.country_id = co.country_id
                WHERE a.address_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":id", $this->address_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function getByName(string $name)
    {
        $pdo = PDOConnexion::getInstance();
        $name = trim($name);

        $sql = "SELECT customer.customer_id, customer.store_id, customer.first_name, customer.last_name, customer.email, address.phone, address.address 
                FROM customer 
                INNER JOIN address ON customer.address_id = address.address_id 
                WHERE customer.first_name = :name OR customer.last_name = :name OR customer.email = :name";
        
        if (strpos($name, ' ') !== false) {
             $parts = explode(' ', $name, 2);
             $p1 = $parts[0];
             $p2 = $parts[1];
             
             $sql .= " OR (customer.first_name = :p1 AND customer.last_name = :p2)";
             $sql .= " OR (customer.first_name = :p2 AND customer.last_name = :p1)";
             
             $stmt = $pdo->prepare($sql);
             $stmt->bindValue(":name", $name, PDO::PARAM_STR);
             $stmt->bindValue(":p1", $p1, PDO::PARAM_STR);
             $stmt->bindValue(":p2", $p2, PDO::PARAM_STR);
        } else {
             $stmt = $pdo->prepare($sql);
             $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        }

        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function update($id, $first_name, $last_name, $email, $address, $phone, $store_id = null)
    {
        $pdo = PDOConnexion::getInstance();
        $sql = "UPDATE customer INNER JOIN address ON customer.address_id = address.address_id 
                SET customer.first_name = :first_name, customer.last_name = :last_name, customer.email = :email, 
                    address.phone = :phone, address.address = :address";
        
        if ($store_id !== null) {
            $sql .= ", customer.store_id = :store_id";
        }
        
        $sql .= " WHERE customer.customer_id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT); 
        $stmt->bindValue(':first_name', $first_name, PDO::PARAM_STR);
        $stmt->bindValue(':last_name', $last_name, PDO::PARAM_STR);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':address', $address, PDO::PARAM_STR);
        $stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
        
        if ($store_id !== null) {
            $stmt->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        }
        
        return $stmt->execute();
    }

    public static function create(PDO $pdo, string $first_name, string $last_name, string $email, int $address_id, int $store_id = 1): bool {
        $active = 1;
        
        $sql = "INSERT INTO customer (store_id, first_name, last_name, email, address_id, active, create_date, last_update) 
                VALUES (:store_id, :first_name, :last_name, :email, :address_id, :active, NOW(), NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':store_id', $store_id, PDO::PARAM_INT);
        $stmt->bindValue(':first_name', $first_name);
        $stmt->bindValue(':last_name', $last_name);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':address_id', $address_id, PDO::PARAM_INT);
        $stmt->bindValue(':active', $active, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public static function getById(int $id) {
        $pdo = PDOConnexion::getInstance(); 
        $sql = "SELECT customer_id, store_id, first_name, last_name, email, address_id, active, create_date, last_update 
                FROM customer WHERE customer_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->setFetchMode(PDO::FETCH_CLASS , 'Customer');
        $stmt->execute();
        return $stmt->fetch(); 
    }

    public function delete(PDO $pdo): bool {
        try {
            $sqlPayment = "DELETE FROM payment WHERE customer_id = :id";
            $stmtP = $pdo->prepare($sqlPayment);
            $stmtP->bindValue(':id', $this->customer_id, PDO::PARAM_INT);
            $stmtP->execute();

            $sqlRental = "DELETE FROM rental WHERE customer_id = :id";
            $stmtR = $pdo->prepare($sqlRental);
            $stmtR->bindValue(':id', $this->customer_id, PDO::PARAM_INT);
            $stmtR->execute();

            $sql = "DELETE FROM customer WHERE customer_id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $this->customer_id, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    public static function searchLike(string $query): array {
        $pdo = PDOConnexion::getInstance(); 
        $sql = "SELECT customer_id, first_name, last_name, email FROM customer 
                WHERE first_name LIKE :q OR last_name LIKE :q OR email LIKE :q 
                LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', '%' . $query . '%');
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Customer');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}