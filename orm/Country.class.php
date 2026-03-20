<?php
    class Country {
        private int $country_id;
        private string $country;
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