<?php
include "../classes/User.php";

// Crate an obj
$user = new User;

// Call the method
$user->login($_POST);
?>