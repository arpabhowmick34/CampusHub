<?php

require_once "../includes/auth_check.php";
require_once "../classes/Club.php";

$club = new Club();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $club->getById($id);

if (!$row) {
    setMessage("That club does not exist.", "danger");
    redirect(url("views/clubs.php"));
}

$membership = $club->getMembership($id, currentUserId());

// only approved members, the leader and admin can see announcements
$isApprovedMember = ($membership && $membership['status'] == "approved");

$canSeeAnnouncements = $isApprovedMember || isAdmin() || $row['leader_id'] == currentUserId();

$members = $club->getMembers($id, "approved");

$pageTitle = $row['name'];

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0"><?php echo e($row['name']); ?></h1>

    <a href="clubs.php" class="btn btn-secondary">Back to clubs</a>

</div>

<?php showMessage(); ?>

<div class="row g-4">

    <div class="col-md-7">

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <span class="badge bg-info text-dark mb-2"><?php echo e($row['club_type']); ?></span>

                <p><?php echo nl2br(e($row['description'])); ?></p>

                <p class="text-muted mb-0">
                    Leader: <?php echo $row['leader_name'] != "" ? e($row['leader_name']) : "Not assigned"; ?>
                    <br>
                    Members: <?php echo e($club->countMembers($id)); ?>
                </p>

                <div class="mt-3">

                    <?php
                    // the leader is not a member, so check leader first
                    if ($row['leader_id'] == currentUserId()) {
                    ?>

                        <span class="badge bg-dark">You lead this club</span>

                        <a href="club_manage.php" class="btn btn-primary">Manage this club</a>

                    <?php } elseif (!$membership) { ?>

                        <a href="club_join.php?id=<?php echo e($row['id']); ?>"
                           class="btn btn-success">Join Club</a>

                    <?php } elseif ($membership['status'] == "pending") { ?>

                        <span class="badge bg-warning text-dark">Your request is waiting for approval</span>

                    <?php } else { ?>

                        <span class="badge bg-success">You are a member</span>

                    <?php } ?>

                </div>

            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-header bg-white"><strong>Announcements</strong></div>

            <div class="card-body">

                <?php if (!$canSeeAnnouncements) { ?>

                    <p class="text-muted mb-0">Join this club to see its announcements.</p>

                <?php } else { ?>

                    <?php $announcements = $club->getAnnouncements($id); ?>

                    <?php if ($announcements->num_rows == 0) { ?>
                        <p class="text-muted mb-0">No announcements yet.</p>
                    <?php } ?>

                    <?php while ($a = $announcements->fetch_assoc()) { ?>

                        <div class="border-bottom pb-2 mb-2">
                            <strong><?php echo e($a['title']); ?></strong>
                            <p class="mb-1"><?php echo nl2br(e($a['message'])); ?></p>
                            <small class="text-muted"><?php echo showDate($a['created_at']); ?></small>
                        </div>

                    <?php } ?>

                <?php } ?>

            </div>

        </div>

    </div>

    <div class="col-md-5">

        <div class="card shadow-sm">

            <div class="card-header bg-white"><strong>Members</strong></div>

            <div class="card-body">

                <?php if ($members->num_rows == 0) { ?>
                    <p class="text-muted mb-0">No approved members yet.</p>
                <?php } ?>

                <?php while ($m = $members->fetch_assoc()) { ?>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            <?php echo e($m['name']); ?>
                            <br><small class="text-muted"><?php echo e($m['department']); ?></small>
                        </div>
                        <small class="text-muted"><?php echo e($m['student_id']); ?></small>
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/page_end.php"); ?>
