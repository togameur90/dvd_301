<?php
require_once("../orm/Staff.class.php");
session_start();
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $userAccount = Staff::search($username, $password);

    if ($userAccount !== false) {
        session_regenerate_id();
		$_SESSION["account"] = $userAccount;
        $_SESSION['staff_store_id'] = $userAccount->store_id;
        header('Location: ../views/admins/tableaudebord.php');
        $_SESSION["logged"] = true;
        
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