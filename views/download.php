<?php

// sends a file to the browser, no HTML here

require_once "../includes/auth_check.php";
require_once "../classes/Material.php";

$material = new Material();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $material->getById($id);

if (!$row) {
    setMessage("That material does not exist.", "danger");
    redirect(url("views/materials.php"));
}

// basename() removes any folder part, so nobody can go outside uploads/
$fileName = basename($row['file_path']);

$path = __DIR__ . "/../uploads/materials/" . $fileName;

if (!file_exists($path)) {
    setMessage("Sorry, that file is missing from the server.", "danger");
    redirect(url("views/materials.php"));
}

// count the download before sending the file
$material->incrementDownload($id);

// tell the browser to download it
header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header("Content-Length: " . filesize($path));

readfile($path);

exit();
