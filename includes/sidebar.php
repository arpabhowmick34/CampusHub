<?php require_once __DIR__ . "/functions.php"; ?>

<?php
// this file is included twice on a page (desktop + mobile menu),
// so no functions here. menuLink() is in functions.php.
?>

<div class="sidebar-menu">

    <?php menuLink("&#127968; Dashboard", "views/dashboard.php", true); ?>

    <?php menuLink("&#128227; Notices",           "views/notices.php",    true); ?>
    <?php menuLink("&#128652; Bus Schedule",      "views/bus.php",        true); ?>
    <?php menuLink("&#128101; Clubs",             "views/clubs.php",      true); ?>
    <?php menuLink("&#128221; Complaints",        "views/complaints.php", true); ?>
    <?php menuLink("&#127890; Lost &amp; Found",  "views/lost_found.php", true); ?>
    <?php menuLink("&#128218; Study Materials",   "views/materials.php",  true); ?>

    <hr class="text-secondary">

    <?php menuLink("&#128100; My Profile", "views/profile.php", true); ?>

    <?php if (isClubLeader()) { ?>
        <?php menuLink("&#11088; Manage My Club", "views/club_manage.php", true); ?>
    <?php } ?>

    <?php if (isAdmin()) { ?>

        <hr class="text-secondary">

        <div class="sidebar-title">ADMIN</div>

        <?php menuLink("&#128202; Admin Dashboard",  "admin/dashboard.php",  true); ?>
        <?php menuLink("&#128101; Manage Users",     "admin/users.php",      true); ?>
        <?php menuLink("&#128227; Manage Notices",   "admin/notices.php",    true); ?>
        <?php menuLink("&#128652; Manage Buses",     "admin/buses.php",      true); ?>
        <?php menuLink("&#128101; Manage Clubs",     "admin/clubs.php",      true); ?>
        <?php menuLink("&#128221; All Complaints",   "admin/complaints.php", true); ?>

    <?php } ?>

    <a href="<?php echo url('logout.php'); ?>" class="btn btn-danger w-100 mt-4">
        Logout
    </a>

</div>
