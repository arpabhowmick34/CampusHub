<?php

require_once "../includes/auth_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$status = isset($_GET['status']) ? $_GET['status'] : "";

// this only returns the logged in student's complaints
$result = $complaint->getByUser(currentUserId(), $status);

$pageTitle = "My Complaints";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">My Complaints</h1>

    <div>
        <?php if (isAdmin()) { ?>
            <a href="<?php echo url('admin/complaints.php'); ?>" class="btn btn-outline-primary">
                All Complaints
            </a>
        <?php } ?>

        <a href="complaint_add.php" class="btn btn-success">+ New Complaint</a>
    </div>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="pending"     <?php if ($status == "pending")     echo "selected"; ?>>Pending</option>
            <option value="in_progress" <?php if ($status == "in_progress") echo "selected"; ?>>In Progress</option>
            <option value="resolved"    <?php if ($status == "resolved")    echo "selected"; ?>>Resolved</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">
        You have not submitted any complaints yet.
    </div>

<?php } ?>

<?php while ($row = $result->fetch_assoc()) { ?>

    <div class="card mb-3 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">

                <h5><?php echo e($row['title']); ?></h5>

                <span class="badge bg-<?php echo e($complaint->statusColour($row['status'])); ?>">
                    <?php echo e($complaint->statusLabel($row['status'])); ?>
                </span>

            </div>

            <p class="text-muted mb-2"><?php echo nl2br(e($row['description'])); ?></p>

            <div class="small text-muted mb-2">
                <?php echo e($row['category']); ?> &bull; <?php echo showDate($row['created_at']); ?>
            </div>

            <?php if ($row['admin_response'] != "") { ?>

                <div class="alert alert-light border mb-2">
                    <strong>Admin reply:</strong><br>
                    <?php echo nl2br(e($row['admin_response'])); ?>
                </div>

            <?php } ?>

            <?php
            // can only edit while it is still pending
            if ($row['status'] == "pending") {
            ?>

                <a href="complaint_edit.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>

                <a href="complaint_delete.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this complaint?');">Delete</a>

            <?php } else { ?>

                <small class="text-muted">
                    This complaint is already being handled, so it can no longer be edited.
                </small>

            <?php } ?>

        </div>

    </div>

<?php } ?>

<?php include("../includes/page_end.php"); ?>
