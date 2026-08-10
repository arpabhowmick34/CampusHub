<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

$search    = isset($_GET['search'])    ? trim($_GET['search']) : "";
$club_type = isset($_GET['club_type']) ? $_GET['club_type']    : "";

$result = $club->getAll($search, $club_type);

$pageTitle = "Clubs";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">University Clubs</h1>

    <div>
        <a href="my_clubs.php" class="btn btn-outline-primary">My Clubs</a>

        <?php if (isAdmin()) { ?>
            <a href="<?php echo url('admin/clubs.php'); ?>" class="btn btn-primary">Manage Clubs</a>
        <?php } ?>
    </div>

</div>

<?php showMessage(); ?>

<?php
// only the admin can create clubs, so tell the others
if (!isAdmin()) {
?>

    <div class="alert alert-light border">
        <small>
            Clubs are created by the university admin.
            To start a new club, ask the admin to create it and make you the leader.
        </small>
    </div>

<?php } ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="Search clubs..." value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-3">
        <select name="club_type" class="form-select">
            <option value="">All types</option>
            <?php printOptions(clubTypeList(), $club_type); ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">No clubs found.</div>

<?php } ?>

<div class="row g-3">

<?php while ($row = $result->fetch_assoc()) { ?>

    <?php
    // am I already a member of this club?
    $membership = $club->getMembership($row['id'], currentUserId());
    ?>

    <div class="col-md-6 col-lg-4">

        <div class="card h-100 shadow-sm">

            <?php if ($row['logo'] != "") { ?>
                <img src="<?php echo url('uploads/items/' . $row['logo']); ?>"
                     class="card-img-top" style="height:160px; object-fit:cover;"
                     alt="<?php echo e($row['name']); ?>">
            <?php } ?>

            <div class="card-body d-flex flex-column">

                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="mb-0"><?php echo e($row['name']); ?></h5>
                    <span class="badge bg-info text-dark"><?php echo e($row['club_type']); ?></span>
                </div>

                <p class="text-muted small flex-grow-1"><?php echo nl2br(e($row['description'])); ?></p>

                <div class="small text-muted mb-3">
                    Leader:
                    <?php echo $row['leader_name'] != "" ? e($row['leader_name']) : "Not assigned"; ?>
                    <br>
                    Members: <?php echo e($club->countMembers($row['id'])); ?>
                </div>

                <div>

                    <a href="club_details.php?id=<?php echo e($row['id']); ?>"
                       class="btn btn-sm btn-outline-primary">View</a>

                    <?php
                    // check leader first, otherwise the leader sees a Join button
                    if ($row['leader_id'] == currentUserId()) {
                    ?>

                        <a href="club_manage.php" class="btn btn-sm btn-primary">Manage</a>

                        <span class="badge bg-dark">You lead this club</span>

                    <?php } elseif (!$membership) { ?>

                        <a href="club_join.php?id=<?php echo e($row['id']); ?>"
                           class="btn btn-sm btn-success">Join Club</a>

                    <?php } elseif ($membership['status'] == "pending") { ?>

                        <span class="badge bg-warning text-dark">Request pending</span>

                    <?php } else { ?>

                        <span class="badge bg-success">Member</span>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

<?php } ?>

</div>

<?php include("../includes/page_end.php"); ?>
