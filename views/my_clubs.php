<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

$result = $club->getClubsForUser(currentUserId());

$pageTitle = "My Clubs";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">My Clubs</h1>

    <a href="clubs.php" class="btn btn-outline-primary">Browse all clubs</a>

</div>

<?php showMessage(); ?>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">
        You have not joined any club yet.
        <a href="clubs.php">Browse the clubs</a> to get started.
    </div>

<?php } ?>

<div class="row g-3">

<?php while ($row = $result->fetch_assoc()) { ?>

    <div class="col-md-6">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <h5 class="mb-0"><?php echo e($row['name']); ?></h5>

                    <?php if ($row['my_status'] == "approved") { ?>
                        <span class="badge bg-success">Member</span>
                    <?php } else { ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php } ?>

                </div>

                <p class="text-muted small"><?php echo nl2br(e($row['description'])); ?></p>

                <a href="club_details.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Open</a>

                <a href="club_leave.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Leave this club?');">Leave</a>

            </div>

        </div>

    </div>

<?php } ?>

</div>

<?php include("../includes/page_end.php"); ?>
