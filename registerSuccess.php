<?php

use PHP28\models\User;

require_once "vendor/autoload.php";

$user = new User();
$message = $user->newUser($_POST['username'], $_POST['password']);

echo $message;