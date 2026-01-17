<?php

require_once "vendor/autoload.php";

use PHP28\controllers\UserController;

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['login'])) {
    $userController = new UserController();
    $userController->login($_POST);
}