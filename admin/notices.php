<?php

require_once "../includes/admin_check.php";
require_once "../classes/Notice.php";

$notice = new Notice();

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$result = $notice->getAll($search, "", "newest");

$pageTitle = "Manage Notices";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Manage Notices</h1>

    <a href="notice_add.php" class="btn btn-success">+ Add Notice</a>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Search notices..." value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>

</form>

<div class="card shadow-sm">

<div class="table-responsive">

<table class="table table-hover mb-0 align-middle">

    <thead class="table-light">
        <tr>
            <th>Title</th>
            <th>Department</th>
            <th>Posted</th>
            <th style="width:160px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows == 0) { ?>
        <tr><td colspan="4" class="text-center text-muted py-4">No notices yet.</td></tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo e($row['title']); ?></td>
            <td><span class="badge bg-primary"><?php echo e($row['department']); ?></span></td>
            <td class="text-muted"><?php echo showDate($row['created_at']); ?></td>
            <td>

                <a href="notice_edit.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>

                <a href="notice_delete.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this notice?');">Delete</a>

            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
