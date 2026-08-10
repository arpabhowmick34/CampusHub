<?php

// top part of every logged in page: navbar + sidebar.
// always use includes/page_end.php after the content.
// set $pageTitle before including this.

require_once __DIR__ . "/functions.php";

include __DIR__ . "/header.php";

?>

<div class="container-fluid">

<div class="row">

    <!-- sidebar, hidden on phones -->
    <div class="col-md-3 col-lg-2 sidebar d-none d-md-block">
        <?php include __DIR__ . "/sidebar.php"; ?>
    </div>

    <!-- content starts -->
    <div class="col-md-9 col-lg-10 p-4">
