<?php

namespace PHP28;


class DB {


    public $connection;


    public function __construct()
    {
        $this->connection = new \PDO("mysql:host:localhost;dbname=php27", "root", "");
    }


}