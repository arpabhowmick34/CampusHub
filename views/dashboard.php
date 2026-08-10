<?php

// this one line checks the login
require_once "../includes/auth_check.php";
require_once "../classes/User.php";
require_once "../classes/Notice.php";
require_once "../classes/Bus.php";
require_once "../classes/Complaint.php";
require_once "../classes/Material.php";
require_once "../classes/Club.php";
require_once "../classes/LostFound.php";

$user      = new User();
$notice    = new Notice();
$bus       = new Bus();
$complaint = new Complaint();
$material  = new Material();
$club      = new Club();
$lostfound = new LostFound();

$profile = $user->getProfile(currentUserId());

// numbers from the database
$myComplaints = $complaint->countOpenByUser(currentUserId());
$myClubs      = $club->getClubsForUser(currentUserId())->num_rows;
$totalNotices = $notice->countAll();
$totalMaterials = $material->countAll();
$openItems    = $lostfound->countOpen();

$nextBus       = $bus->getNextDeparture("student");
$latestNotices = $notice->getLatest(5);

$pageTitle = "Dashboard";

include("../includes/page_start.php");

?>

<?php showMessage(); ?>

<h1 class="mb-1">Welcome, <?php echo e($profile['name']); ?></h1>

<p class="text-muted">
    <?php echo e($profile['department']); ?>
    &bull;
    Student ID: <?php echo e($profile['student_id']); ?>
</p>

<hr>

<!-- my numbers -->

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <a href="complaints.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-warning"><?php echo e($myComplaints); ?></h3>
                    <p>My Open Complaints</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="my_clubs.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-info"><?php echo e($myClubs); ?></h3>
                    <p>My Clubs</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="lost_found.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-danger"><?php echo e($openItems); ?></h3>
                    <p>Open Lost &amp; Found</p>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- campus numbers -->

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <a href="notices.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-primary"><?php echo e($totalNotices); ?></h3>
                    <p>Notices</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="materials.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-success"><?php echo e($totalMaterials); ?></h3>
                    <p>Study Materials</p>
                </div>
            </div>
        </a>
    </div>

</div>

<div class="row g-4">

    <!-- latest notices -->
    <div class="col-md-7">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Latest Notices</strong>
                <a href="notices.php" class="btn btn-sm btn-outline-primary">See all</a>
            </div>

            <div class="card-body">

                <?php if ($latestNotices->num_rows == 0) { ?>
                    <p class="text-muted mb-0">No notices posted yet.</p>
                <?php } ?>

                <?php while ($row = $latestNotices->fetch_assoc()) { ?>

                    <div class="border-bottom pb-2 mb-2">

                        <div class="d-flex justify-content-between">
                            <strong><?php echo e($row['title']); ?></strong>
                            <span class="badge bg-primary"><?php echo e($row['department']); ?></span>
                        </div>

                        <small class="text-muted"><?php echo showDate($row['created_at']); ?></small>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- next bus -->
    <div class="col-md-5">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Next Bus from Campus</strong>
                <a href="bus.php" class="btn btn-sm btn-outline-primary">Schedule</a>
            </div>

            <div class="card-body">

                <?php if ($nextBus) { ?>

                    <h2 class="<?php echo $nextBus['when'] == 'today' ? 'text-success' : 'text-muted'; ?> mb-1">
                        <?php echo showTime($nextBus['bus']['departure_time']); ?>
                    </h2>

                    <p class="mb-1">
                        <?php if ($nextBus['when'] == "tomorrow") { ?>
                            <span class="badge bg-secondary">Tomorrow</span>
                        <?php } else { ?>
                            <span class="badge bg-dark">in <?php echo e(showMinutes($nextBus['minutes'])); ?></span>
                        <?php } ?>
                    </p>

                    <p class="mb-1"><?php echo e($nextBus['bus']['route_name']); ?></p>

                    <small class="text-muted">
                        Bus <?php echo e($nextBus['bus']['bus_number']); ?>
                        <?php if ($nextBus['bus']['driver_name'] != "") { ?>
                            &bull; <?php echo e($nextBus['bus']['driver_name']); ?>
                        <?php } ?>
                    </small>

                <?php } else { ?>

                    <p class="text-muted mb-0">
                        No buses in the timetable yet.
                    </p>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/page_end.php"); ?>
