<?php

namespace PHP28\models;


class DB {


    public $connection;


    public function __construct()
    {
        $this->connection = new \PDO("mysql:host=localhost;dbname=php-27", "root", "");
    }


}