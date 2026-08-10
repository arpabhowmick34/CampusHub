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

// only the owner or an admin
if ($row['user_id'] != currentUserId() && !isAdmin()) {
    setMessage("You can only delete your own posts.", "danger");
    redirect(url("views/lost_found.php"));
}

if ($item->delete($id)) {
    setMessage("Item deleted.", "success");
} else {
    setMessage("Could not delete the item.", "danger");
}

redirect(url("views/lost_found.php"));
