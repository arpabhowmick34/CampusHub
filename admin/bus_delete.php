<?php

require_once "../includes/admin_check.php";
require_once "../classes/Bus.php";

$bus = new Bus();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $bus->getById($id);

if (!$row) {
    setMessage("That bus trip does not exist.", "danger");
    redirect(url("admin/buses.php"));
}

if ($bus->delete($id)) {
    setMessage("Bus trip deleted.", "success");
} else {
    setMessage("Could not delete the bus trip.", "danger");
}

redirect(url("admin/buses.php"));
