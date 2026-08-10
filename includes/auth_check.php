<?php

// Add this on top of every page that needs login.

require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/../classes/User.php";

if (!isLoggedIn()) {
    setMessage("Please login first.", "warning");
    redirect(url("views/login.php"));
}

// Load the user again from the database.
// If the account was deleted, log them out. If the role changed, use the new one.
$authUser = new User();

$authProfile = $authUser->getProfile($_SESSION['user']['id']);

if (!$authProfile) {

    session_unset();
    session_destroy();
    session_start();

    setMessage("Your account no longer exists. Please login again.", "warning");

    redirect(url("views/login.php"));
}

$_SESSION['user']['name']  = $authProfile['name'];
$_SESSION['user']['email'] = $authProfile['email'];
$_SESSION['user']['role']  = $authProfile['role'];
