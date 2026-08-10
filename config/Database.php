<?php

require_once __DIR__ . "/config.php";

date_default_timezone_set(APP_TIMEZONE);

class Database
{
    protected $conn;

    // static = shared by all objects, so we open only one connection
    private static $sharedConn = null;

    public function connect()
    {
        if (self::$sharedConn == null) {

            try {

                self::$sharedConn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

                self::$sharedConn->set_charset("utf8mb4");

            } catch (mysqli_sql_exception $e) {

                die("Database connection failed. Is MySQL running? Check config/config.php");
            }
        }

        $this->conn = self::$sharedConn;

        return $this->conn;
    }
}
