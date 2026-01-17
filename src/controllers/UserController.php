<?php

namespace PHP28\controllers;

use PHP28\models\User;
use PHP28\Services\SessionService;

class UserController extends SessionService {


    public function login(array $data): void
    {
        if(!isset($data['username'])) {
            die("Niste prosledili username");
        }

        if(!isset($data['password'])) {
            die("Niste prosledili sifru!");
        }

        $userModel = new User();
        if(!$userModel->userExists($data['username'])) {
            die("Ovaj korisnik ne postoji!");
        }

        $user = $userModel->getUserByUsername($data['username']);

        if($user['password'] !== $data['password']) {
            die("Sifre se ne podudaraju!");
        }

        $this->setSession('user_id', $user['id'])
            ->setSession('loggedIn', true);


        var_dump($_SESSION);
    }
}