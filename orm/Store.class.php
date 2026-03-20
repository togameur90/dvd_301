<?php
    class Store {
        private int $store_id;
        private int $manager_staff_id;
        private int $addresse_id;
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
        
        public static function getAll() {
            $pdo = PDOConnexion::getInstance();
            $sql = "SELECT s.store_id, a.address, c.city 
                    FROM store s 
                    JOIN address a ON s.address_id = a.address_id 
                    JOIN city c ON a.city_id = c.city_id";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

?>