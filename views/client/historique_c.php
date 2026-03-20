<?php
require_once("../../orm/Customer.class.php");
session_start();
session_regenerate_id();
$hist = Customer::historique($_SESSION["account"]->email);
var_dump($hist);
?>
<tr>
    <td><?= htmlspecialchars($_SESSION["account"]->first_name) ?></td>
    <td><?= htmlspecialchars($_SESSION["account"]->last_name) ?></td>
    <td><?= htmlspecialchars($_SESSION["account"]->email) ?></td>
</tr>