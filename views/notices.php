<?php

require_once "../includes/auth_check.php";
require_once "../classes/Notice.php";

$notice = new Notice();

// Read the search / filter / sort values from the URL.
$search     = isset($_GET['search'])     ? trim($_GET['search'])  : "";
$department = isset($_GET['department']) ? $_GET['department']    : "";
$sort       = isset($_GET['sort'])       ? $_GET['sort']          : "newest";

$result = $notice->getAll($search, $department, $sort);

$pageTitle = "Notices";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Notices</h1>

    <?php if (isAdmin()) { ?>
        <a href="<?php echo url('admin/notices.php'); ?>" class="btn btn-primary">
            Manage Notices
        </a>
    <?php } ?>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="Search notices..."
               value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-3">
        <select name="department" class="form-select">
            <option value="">All Departments</option>
            <?php printOptions(departmentList(), $department); ?>
        </select>
    </div>

    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="newest">Newest first</option>
            <option value="oldest" <?php if ($sort == "oldest") echo "selected"; ?>>Oldest first</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">No notices found.</div>

<?php } ?>

<?php while ($row = $result->fetch_assoc()) { ?>

    <div class="card mb-3 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between">

                <h5><?php echo e($row['title']); ?></h5>

                <span class="badge bg-primary"><?php echo e($row['department']); ?></span>

            </div>

            <p class="mb-2"><?php echo nl2br(e($row['description'])); ?></p>

            <?php if ($row['file'] != "") { ?>
                <a href="<?php echo url('uploads/notices/' . $row['file']); ?>"
                   class="btn btn-sm btn-outline-secondary mb-2" target="_blank">
                    Download Attachment
                </a>
            <?php } ?>

            <div class="text-muted small">
                Posted by <?php echo e($row['posted_by_name']); ?>
                &bull; <?php echo showDate($row['created_at']); ?>
            </div>

        </div>

    </div>

<?php } ?>

<?php include("../includes/page_end.php"); ?>
