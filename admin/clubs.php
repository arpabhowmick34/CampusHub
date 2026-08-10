<?php

require_once "../includes/admin_check.php";
require_once "../classes/Club.php";

$club = new Club();

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$result = $club->getAll($search, "");

$pageTitle = "Manage Clubs";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Manage Clubs</h1>

    <a href="club_add.php" class="btn btn-success">+ Add Club</a>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Search clubs..." value="<?php echo e($search); ?>">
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
            <th>Club</th>
            <th>Type</th>
            <th>Leader</th>
            <th>Members</th>
            <th style="width:160px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows == 0) { ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No clubs yet.</td></tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo e($row['name']); ?></td>
            <td><span class="badge bg-info text-dark"><?php echo e($row['club_type']); ?></span></td>
            <td><?php echo $row['leader_name'] != "" ? e($row['leader_name']) : "<span class='text-muted'>Not assigned</span>"; ?></td>
            <td><?php echo e($club->countMembers($row['id'])); ?></td>
            <td>
                <a href="club_edit.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>

                <a href="club_delete.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this club? Its members and announcements will also be removed.');">Delete</a>
            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
