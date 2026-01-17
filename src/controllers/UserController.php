<?php

namespace PHP28\controllers;

use PHP28\models\User;
use PHP28\Services\SessionService;

class UserController extends SessionService {

    private function credentialsExist(array $data): bool
    {
        if(!isset($data['username']) || !isset($data['password'])) {
            return false;
        }

        return true;
    }


    public function login(array $data): void
    {
        if(!$this->credentialsExist($data)) {
            die("Niste prosledili username ili šifru!");
        }

        $userModel = new User();
        if(!$userModel->userExists($data['username'])) {
            die("Ovaj korisnik ne postoji!");
        }

        $user = $userModel->getUserByUsername($data['username']);

        if(!password_verify($data['password'], $user['password'])) {
            die("Pogrešan username ili šifra!");
        }

//        if($user['password'] !== $data['password']) {
//            die("Sifre se ne podudaraju!");
//        }

        $this->setSession('user_id', $user['id'])
            ->setSession('loggedIn', true);


        var_dump($_SESSION);
    }

    public function register(array $data)
    {
        if(!$this->credentialsExist($data)) {
            die("Niste prosledili username ili šifru!");
        }

        $anotherUser = new User();
        $message = $anotherUser->newUser($data);
        echo $message;
    }
}