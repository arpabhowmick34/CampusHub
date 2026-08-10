<?php

require_once "../includes/admin_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $complaint->getById($id);

if (!$row) {
    setMessage("That complaint does not exist.", "danger");
    redirect(url("admin/complaints.php"));
}

$message = "";

if (isset($_POST['respond'])) {

    $status   = $_POST['status'];
    $response = trim($_POST['admin_response']);

    if ($complaint->updateStatus($id, $status, $response)) {

        setMessage("Complaint updated.", "success");

        redirect(url("admin/complaints.php"));
    }

    $message = "Could not update the complaint.";
}

$pageTitle = "Complaint";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Complaint</h1>

    <a href="complaints.php" class="btn btn-secondary">Back to list</a>

</div>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="row g-4">

    <div class="col-md-7">

        <div class="card shadow-sm">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">
                    <h4><?php echo e($row['title']); ?></h4>
                    <span class="badge bg-<?php echo e($complaint->statusColour($row['status'])); ?>">
                        <?php echo e($complaint->statusLabel($row['status'])); ?>
                    </span>
                </div>

                <p class="text-muted small mb-3">
                    <?php echo e($row['category']); ?> &bull;
                    <?php echo showDate($row['created_at']); ?>
                </p>

                <p><?php echo nl2br(e($row['description'])); ?></p>

            </div>

        </div>

    </div>

    <div class="col-md-5">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white"><strong>Submitted by</strong></div>

            <div class="card-body">
                <p class="mb-1"><strong><?php echo e($row['student_name']); ?></strong></p>
                <p class="mb-1 text-muted"><?php echo e($row['student_id']); ?></p>
                <p class="mb-0 text-muted"><?php echo e($row['email']); ?></p>
            </div>

        </div>

        <div class="card shadow-sm">

            <div class="card-header bg-white"><strong>Respond</strong></div>

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="pending"     <?php if ($row['status'] == "pending")     echo "selected"; ?>>Pending</option>
                            <option value="in_progress" <?php if ($row['status'] == "in_progress") echo "selected"; ?>>In Progress</option>
                            <option value="resolved"    <?php if ($row['status'] == "resolved")    echo "selected"; ?>>Resolved</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Reply to the student</label>
                        <textarea name="admin_response" class="form-control" rows="5"><?php echo e($row['admin_response']); ?></textarea>
                    </div>

                    <button type="submit" name="respond" class="btn btn-primary w-100">
                        Save Response
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/page_end.php"); ?>
