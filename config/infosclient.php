<?php
session_start();
require_once("../orm/Customer.class.php");
require_once("../orm/PDOConnexion.class.php");

if (isset($_POST['nom']) || isset($_POST['prenom']) || isset($_POST['email']) || isset($_POST['address']) || isset($_POST['phone'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $store_id = (int)$_POST['store_id'];
    $id = (int)$_POST['customer_id'];

    $insert_client = Customer::update($id, $prenom, $nom, $email, $address, $phone, $store_id);

    header('Location: ../views/admins/tableaudebord.php');
    exit();
} else {
    header('Location: ../views/admins/tableaudebord.php');
    exit();
}
?>