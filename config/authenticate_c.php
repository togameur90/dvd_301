<?php
require_once("../orm/Customer.class.php");
session_start();
session_regenerate_id();
if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $CustomerAccount = Customer::search($email);

    if ($CustomerAccount !== false) {
		$_SESSION["account"] = $CustomerAccount;
        header('Location: ../views/client/historique_c.php');
        
    } else {
		$_SESSION["erreur"] = "Crédits non reconnus";
        $_SESSION['login_error'] = "Identifiants incorrects.";
        header('Location: ../index.php');
    }
} else {
    $_SESSION['login_error'] = "Veuillez remplir les champs de connexion.";
    header('Location: ../index.php');
    
}
?>