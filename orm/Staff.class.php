<?php
    require_once("PDOConnexion.class.php");

    class Staff {
        private int $staff_id;
        private string $first_name;
        private string $last_name;
        private int $address_id;
        private $picture;
        private ?string $email;
        private int $store_id;
        private int $active;
        private string $username;
        private ?string $password;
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

        public function __set(string $name, $value) {
            $this->$name = $value;
        }
        
        public static function search(string $username, string $password) {
            $pdo = PDOConnexion::getInstance(); 
            $sql = "SELECT staff_id, first_name, last_name, address_id, picture, email, store_id, active, username, password, last_update 
                    FROM staff WHERE username = :username AND password = :password";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":username", $username, PDO::PARAM_STR);
            $stmt->bindValue(":password", $password, PDO::PARAM_STR);
            $stmt->setFetchMode(PDO::FETCH_CLASS , 'Staff');
            $stmt->execute();
            return $stmt->fetch(); 
        }

        public static function getById(int $id) {
            $pdo = PDOConnexion::getInstance(); 
            $sql = "SELECT staff_id, first_name, last_name, address_id, picture, email, store_id, active, username, password, last_update 
                    FROM staff WHERE staff_id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->setFetchMode(PDO::FETCH_CLASS , 'Staff');
            $stmt->execute();
            return $stmt->fetch(); 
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

        public function update(string $nom, string $prenom, string $email, string $username, string $phone, string $adresse, string $zip) {
            $pdo = PDOConnexion::getInstance();
            
            try {
                $pdo->beginTransaction();
    
                $sqlStaff = "UPDATE staff 
                             SET first_name = :nom, last_name = :prenom, email = :email, username = :username, last_update = NOW() 
                             WHERE staff_id = :id";
                $stmt = $pdo->prepare($sqlStaff);
                $stmt->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':email' => $email,
                    ':username' => $username,
                    ':id' => $this->staff_id
                ]);
    
                $sqlAddr = "UPDATE address 
                            SET address = :adresse, postal_code = :zip, phone = :phone, last_update = NOW() 
                            WHERE address_id = :addr_id";
                $stmt2 = $pdo->prepare($sqlAddr);
                $stmt2->execute([
                    ':adresse' => $adresse,
                    ':zip' => $zip,
                    ':phone' => $phone,
                    ':addr_id' => $this->address_id
                ]);
    
                $pdo->commit();
                
                $this->first_name = $nom;
                $this->last_name = $prenom;
                $this->email = $email;
                $this->username = $username;
                
                return true;
    
            } catch (Exception $e) {
                $pdo->rollBack();
                return false;
            }
        }
    }
?>