<?php

require_once "../includes/auth_check.php";
require_once "../classes/LostFound.php";

$item = new LostFound();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $item->getById($id);

if (!$row) {
    setMessage("That item does not exist.", "danger");
    redirect(url("views/lost_found.php"));
}

// only the person who posted it can mark it claimed
if ($row['user_id'] != currentUserId() && !isAdmin()) {
    setMessage("Only the person who posted this item can mark it claimed.", "danger");
    redirect(url("views/lost_found.php"));
}

if ($item->markClaimed($id)) {
    setMessage("Item marked as claimed.", "success");
} else {
    setMessage("Could not update the item.", "danger");
}

redirect(url("views/lost_found.php"));
