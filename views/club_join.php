<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $club->getById($id);

if (!$row) {
    setMessage("That club does not exist.", "danger");
    redirect(url("views/clubs.php"));
}

// cannot join a club you already lead. the button is hidden but
// somebody could still type this address.
if ($row['leader_id'] == currentUserId()) {
    setMessage("You already lead this club.", "info");
    redirect(url("views/club_manage.php"));
}

// user id comes from the session
$result = $club->joinClub($id, currentUserId());

if ($result == "success") {
    setMessage("Request sent. The club leader will approve it.", "success");
} elseif ($result == "already") {
    setMessage("You have already joined or requested this club.", "info");
} else {
    setMessage("Could not send your request.", "danger");
}

redirect(url("views/clubs.php"));
