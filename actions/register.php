<?php
include "../classes/User.php";

// Create an ojt
$user = new User;

// Call the method
$user->store($_POST);
?>