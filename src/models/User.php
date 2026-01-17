<?php

namespace PHP28\models;

class User extends DB
{
    public function userExists(string $username): bool
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = :name");
        $stmt->bindParam(":name", $username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getUserByUsername(string $username): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE username = :name");
        $stmt->bindParam(":name", $username);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function newUser(array $data): string
    {
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $stmt = $this->connection->prepare("INSERT INTO users (username, password) VALUES(:username, :password)");

        $stmt->execute([
           ":username" => $data['username'],
           ":password" => $hashedPassword
        ]);

        return "Uspešno ste se registrovali!";
    }
}