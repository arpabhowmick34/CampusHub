<?php

date_default_timezone_set('Asia/Dhaka');

class Database
{
    private $host = "localhost";
    private $dbname = "campushub";
    private $username = "root";
    private $password = "";

    protected $conn;

    public function connect()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Database Connection Failed!");
        }

        return $this->conn;
    }
}