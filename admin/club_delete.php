<?php

require_once "../includes/admin_check.php";
require_once "../classes/Club.php";
require_once "../classes/User.php";

$club = new Club();
$user = new User();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $club->getById($id);

if (!$row) {
    setMessage("That club does not exist.", "danger");
    redirect(url("admin/clubs.php"));
}

$leaderId = $row['leader_id'];

if ($club->delete($id)) {

    // club is gone so the leader is not a leader any more
    if ($leaderId > 0) {

        $person = $user->getProfile($leaderId);

        if ($person && $person['role'] == "club_leader" && !$club->getClubByLeader($leaderId)) {
            $user->setRole($leaderId, "student");
        }
    }

    setMessage("Club deleted.", "success");

} else {
    setMessage("Could not delete the club.", "danger");
}

redirect(url("admin/clubs.php"));
