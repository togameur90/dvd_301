<?php
    class Payment {
        private int $payment_id;
        private int $customer_id;
        private int $staff_id;
        private int $rental_id;
        private int $amout;
        private string $payment_date;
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
        
    }

?>