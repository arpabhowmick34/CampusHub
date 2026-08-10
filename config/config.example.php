<?php

// Copy this file to config/config.php and put your own values.


// Database
// use 127.0.0.1 instead of localhost, otherwise PHP looks for a socket file
define("DB_HOST", "127.0.0.1");
define("DB_NAME", "campushub");
define("DB_USER", "root");
define("DB_PASS", "");


// Gmail (App Password, not the normal password)
define("MAIL_HOST", "smtp.gmail.com");
define("MAIL_PORT", 587);
define("MAIL_USER", "");
define("MAIL_PASS", "");
define("MAIL_FROM_NAME", "CampusHub");


// Finds the folder name automatically:
// XAMPP gives "/CampusHub/", php -S gives "/"
function detectBaseUrl()
{
    $project = str_replace("\\", "/", dirname(__DIR__));

    if (empty($_SERVER['DOCUMENT_ROOT'])) {
        return "/";
    }

    $docRoot = realpath($_SERVER['DOCUMENT_ROOT']);

    if ($docRoot === false) {
        return "/";
    }

    $docRoot = rtrim(str_replace("\\", "/", $docRoot), "/");

    if (strpos($project, $docRoot) !== 0) {
        return "/";
    }

    return rtrim(substr($project, strlen($docRoot)), "/") . "/";
}

define("BASE_URL", detectBaseUrl());


define("APP_TIMEZONE", "Asia/Dhaka");
