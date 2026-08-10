<?php

require_once "../includes/admin_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$search   = isset($_GET['search'])   ? trim($_GET['search']) : "";
$status   = isset($_GET['status'])   ? $_GET['status']       : "";
$category = isset($_GET['category']) ? $_GET['category']     : "";

$result = $complaint->getAll($search, $status, $category);

$pageTitle = "All Complaints";

include("../includes/page_start.php");

?>

<h1 class="mb-4">All Complaints</h1>

<?php showMessage(); ?>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-warning"><?php echo e($complaint->countByStatus('pending')); ?></h3>
                <p>Pending</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-info"><?php echo e($complaint->countByStatus('in_progress')); ?></h3>
                <p>In Progress</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-success"><?php echo e($complaint->countByStatus('resolved')); ?></h3>
                <p>Resolved</p>
            </div>
        </div>
    </div>

</div>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search complaints..." value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <option value="pending"     <?php if ($status == "pending")     echo "selected"; ?>>Pending</option>
            <option value="in_progress" <?php if ($status == "in_progress") echo "selected"; ?>>In Progress</option>
            <option value="resolved"    <?php if ($status == "resolved")    echo "selected"; ?>>Resolved</option>
        </select>
    </div>

    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            <?php printOptions(complaintCategoryList(), $category); ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<div class="card shadow-sm">

<div class="table-responsive">

<table class="table table-hover mb-0 align-middle">

    <thead class="table-light">
        <tr>
            <th>Title</th>
            <th>Student</th>
            <th>Category</th>
            <th>Status</th>
            <th>Date</th>
            <th style="width:100px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows == 0) { ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No complaints found.</td></tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo e($row['title']); ?></td>
            <td>
                <?php echo e($row['student_name']); ?>
                <br><small class="text-muted"><?php echo e($row['student_id']); ?></small>
            </td>
            <td><?php echo e($row['category']); ?></td>
            <td>
                <span class="badge bg-<?php echo e($complaint->statusColour($row['status'])); ?>">
                    <?php echo e($complaint->statusLabel($row['status'])); ?>
                </span>
            </td>
            <td class="text-muted"><?php echo showDate($row['created_at']); ?></td>
            <td>
                <a href="complaint_view.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Open</a>
            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
