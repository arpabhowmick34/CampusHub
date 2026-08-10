<?php

// no HTML here, just delete and go back

require_once "../includes/admin_check.php";
require_once "../classes/Notice.php";

$notice = new Notice();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $notice->getById($id);

if (!$row) {
    setMessage("That notice does not exist.", "danger");
    redirect(url("admin/notices.php"));
}

if ($notice->delete($id)) {
    setMessage("Notice deleted.", "success");
} else {
    setMessage("Could not delete the notice.", "danger");
}

redirect(url("admin/notices.php"));
