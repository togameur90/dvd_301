<?php
    class Address {
        private int $address_id;
        private string $address;
        private string $address2;
        private string $district;
        private int $city_id; 
        private string $postal_code;
        private string $phone;
        private $location;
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
        
    public static function create(PDO $pdo, string $address, string $phone, string $postal_code = "00000", int $city_id = 1): int {
        $address2 = "";
        $district = "N/A";
        
        $sql = "INSERT INTO address (address, address2, district, city_id, postal_code, phone, last_update) 
                VALUES (:address, :address2, :district, :city_id, :postal_code, :phone, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':address', $address);
        $stmt->bindValue(':address2', $address2);
        $stmt->bindValue(':district', $district);
        $stmt->bindValue(':city_id', $city_id, PDO::PARAM_INT);
        $stmt->bindValue(':postal_code', $postal_code);
        $stmt->bindValue(':phone', $phone); 
        
        $stmt->execute();
        
        return (int)$pdo->lastInsertId();
    }
}
?>