<?php

require_once "../includes/auth_check.php";
require_once "../classes/Material.php";

$material = new Material();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $material->getById($id);

if (!$row) {
    setMessage("That material does not exist.", "danger");
    redirect(url("views/materials.php"));
}

// only the uploader or an admin
if ($row['uploaded_by'] != currentUserId() && !isAdmin()) {
    setMessage("You can only delete materials you uploaded.", "danger");
    redirect(url("views/materials.php"));
}

if ($material->delete($id)) {

    // delete the real file too
    $path = __DIR__ . "/../uploads/materials/" . $row['file_path'];

    if (file_exists($path)) {
        unlink($path);
    }

    setMessage("Material deleted.", "success");

} else {
    setMessage("Could not delete the material.", "danger");
}

redirect(url("views/materials.php"));
