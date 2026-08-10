<?php

require_once "../includes/admin_check.php";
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

// totals
$totalUsers     = $user->countUsers();
$totalStudents  = $user->countByRole('student');
$totalLeaders   = $user->countByRole('club_leader');
$totalAdmins    = $user->countByRole('admin');

$totalNotices   = $notice->countAll();
$totalBuses     = $bus->countAll();
$totalClubs     = $club->countAll();
$totalMaterials = $material->countAll();
$totalItems     = $lostfound->countAll();
$openItems      = $lostfound->countOpen();

// complaints by status
$pending    = $complaint->countByStatus('pending');
$inProgress = $complaint->countByStatus('in_progress');
$resolved   = $complaint->countByStatus('resolved');
$totalComplaints = $complaint->countAll();

// percentage for the bars, and never divide by zero
function percent($part, $total)
{
    if ($total == 0) {
        return 0;
    }

    return round(($part / $total) * 100);
}

$latestComplaints = $complaint->getLatest(5);
$latestUsers      = $user->getLatest(5);

$pageTitle = "Admin Dashboard";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Admin Dashboard</h1>

<?php showMessage(); ?>

<!-- big numbers -->

<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <a href="users.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-primary"><?php echo e($totalUsers); ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="complaints.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-warning"><?php echo e($pending); ?></h3>
                    <p>Pending Complaints</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="clubs.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-info"><?php echo e($totalClubs); ?></h3>
                    <p>Clubs</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="<?php echo url('views/lost_found.php'); ?>" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3 class="text-danger"><?php echo e($openItems); ?></h3>
                    <p>Open Lost Items</p>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- second row -->

<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <a href="notices.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3><?php echo e($totalNotices); ?></h3>
                    <p>Notices</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="buses.php" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3><?php echo e($totalBuses); ?></h3>
                    <p>Bus Trips</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="<?php echo url('views/materials.php'); ?>" class="text-decoration-none">
            <div class="card stat-card text-center shadow-sm">
                <div class="card-body">
                    <h3><?php echo e($totalMaterials); ?></h3>
                    <p>Study Materials</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3><?php echo e($totalItems); ?></h3>
                <p>Lost &amp; Found Posts</p>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <!-- complaint chart -->
    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white">
                <strong>Complaints by Status</strong>
                <span class="text-muted">(<?php echo e($totalComplaints); ?> total)</span>
            </div>

            <div class="card-body">

                <?php if ($totalComplaints == 0) { ?>

                    <p class="text-muted mb-0">No complaints submitted yet.</p>

                <?php } else { ?>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Pending</span>
                            <span><?php echo e($pending); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-warning"
                                 style="width: <?php echo e(percent($pending, $totalComplaints)); ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>In Progress</span>
                            <span><?php echo e($inProgress); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-info"
                                 style="width: <?php echo e(percent($inProgress, $totalComplaints)); ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between">
                            <span>Resolved</span>
                            <span><?php echo e($resolved); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-success"
                                 style="width: <?php echo e(percent($resolved, $totalComplaints)); ?>%"></div>
                        </div>
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- users by role -->
    <div class="col-md-6">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white">
                <strong>Users by Role</strong>
                <span class="text-muted">(<?php echo e($totalUsers); ?> total)</span>
            </div>

            <div class="card-body">

                <?php if ($totalUsers == 0) { ?>

                    <p class="text-muted mb-0">No users registered yet.</p>

                <?php } else { ?>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Students</span>
                            <span><?php echo e($totalStudents); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-primary"
                                 style="width: <?php echo e(percent($totalStudents, $totalUsers)); ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Club Leaders</span>
                            <span><?php echo e($totalLeaders); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-info"
                                 style="width: <?php echo e(percent($totalLeaders, $totalUsers)); ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between">
                            <span>Admins</span>
                            <span><?php echo e($totalAdmins); ?></span>
                        </div>
                        <div class="progress" style="height:14px;">
                            <div class="progress-bar bg-dark"
                                 style="width: <?php echo e(percent($totalAdmins, $totalUsers)); ?>%"></div>
                        </div>
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<div class="row g-4">

    <!-- recent complaints -->
    <div class="col-md-7">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Recent Complaints</strong>
                <a href="complaints.php" class="btn btn-sm btn-outline-primary">See all</a>
            </div>

            <div class="card-body">

                <?php if ($latestComplaints->num_rows == 0) { ?>
                    <p class="text-muted mb-0">Nothing submitted yet.</p>
                <?php } ?>

                <?php while ($row = $latestComplaints->fetch_assoc()) { ?>

                    <div class="d-flex justify-content-between border-bottom py-2">

                        <div>
                            <a href="complaint_view.php?id=<?php echo e($row['id']); ?>">
                                <?php echo e($row['title']); ?>
                            </a>
                            <br>
                            <small class="text-muted">
                                <?php echo e($row['student_name']); ?> &bull;
                                <?php echo showDate($row['created_at']); ?>
                            </small>
                        </div>

                        <span class="badge bg-<?php echo e($complaint->statusColour($row['status'])); ?> align-self-start">
                            <?php echo e($complaint->statusLabel($row['status'])); ?>
                        </span>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- newest users -->
    <div class="col-md-5">

        <div class="card shadow-sm h-100">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Newest Users</strong>
                <a href="users.php" class="btn btn-sm btn-outline-primary">Manage</a>
            </div>

            <div class="card-body">

                <?php if ($latestUsers->num_rows == 0) { ?>
                    <p class="text-muted mb-0">No users yet.</p>
                <?php } ?>

                <?php while ($row = $latestUsers->fetch_assoc()) { ?>

                    <div class="d-flex justify-content-between border-bottom py-2">

                        <div>
                            <?php echo e($row['name']); ?>
                            <br><small class="text-muted"><?php echo e($row['department']); ?></small>
                        </div>

                        <span class="badge bg-secondary align-self-start">
                            <?php echo e($row['role']); ?>
                        </span>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/page_end.php"); ?>
