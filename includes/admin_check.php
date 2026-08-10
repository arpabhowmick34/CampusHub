<?php

// Add this on top of every admin page.

require_once __DIR__ . "/auth_check.php";

if (!isAdmin()) {
    setMessage("You are not allowed to open that page.", "danger");
    redirect(url("views/dashboard.php"));
}
