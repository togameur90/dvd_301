<?php
require_once("PDOConnexion.class.php");

class Language {
    public $language_id;
    public $name;
    public $last_update;

    public function __construct(array $data = []){
        if(!empty($data)){
            foreach($data as $key => $value){
                $this->$key = $value;
            }
        }
    }

    public static function getAll(PDO $pdo): array {
        $stmt = $pdo->query("SELECT * FROM language ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Language');
    }
}
?>