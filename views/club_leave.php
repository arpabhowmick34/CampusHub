<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// find my membership row for this club
$membership = $club->getMembership($id, currentUserId());

if (!$membership) {
    setMessage("You are not a member of that club.", "danger");
    redirect(url("views/my_clubs.php"));
}

if ($club->removeMember($membership['id'])) {
    setMessage("You have left the club.", "success");
} else {
    setMessage("Could not leave the club.", "danger");
}

redirect(url("views/my_clubs.php"));
