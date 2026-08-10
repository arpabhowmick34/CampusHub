<?php

require_once "includes/functions.php";

session_unset();

session_destroy();

// start a new session just for the message
session_start();

setMessage("You have been logged out.", "success");

redirect(url("views/login.php"));
