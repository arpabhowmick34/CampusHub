<?php

require_once "../includes/auth_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $complaint->getById($id);

if (!$row) {
    setMessage("That complaint does not exist.", "danger");
    redirect(url("views/complaints.php"));
}

// The owner can delete it. An admin can delete any complaint.
if ($row['user_id'] != currentUserId() && !isAdmin()) {
    setMessage("You can only delete your own complaints.", "danger");
    redirect(url("views/complaints.php"));
}

if ($complaint->delete($id)) {
    setMessage("Complaint deleted.", "success");
} else {
    setMessage("Could not delete the complaint.", "danger");
}

redirect(url("views/complaints.php"));
