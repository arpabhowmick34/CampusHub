<?php

require_once "../includes/admin_check.php";
require_once "../classes/Bus.php";

$bus = new Bus();

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$result = $bus->getAll($search, "", "", "time");

$pageTitle = "Manage Buses";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Manage Bus Schedule</h1>

    <a href="bus_add.php" class="btn btn-success">+ Add Bus Trip</a>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Search a stop..." value="<?php echo e($search); ?>">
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
            <th>Route</th>
            <th>To Campus</th>
            <th>From Campus</th>
            <th>Bus</th>
            <th>Driver</th>
            <th>For</th>
            <th style="width:150px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows == 0) { ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No bus trips yet.</td></tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td>
                <?php echo e($row['route_name']); ?>
                <?php if ($row['is_temporary'] == 1) { ?>
                    <span class="badge bg-warning text-dark">Temporary</span>
                <?php } ?>
            </td>
            <td><?php echo showTime($row['arrival_time']); ?></td>
            <td><?php echo showTime($row['departure_time']); ?></td>
            <td><?php echo e($row['bus_number']); ?></td>
            <td><?php echo $row['driver_name'] != "" ? e($row['driver_name']) : "&ndash;"; ?></td>
            <td><span class="badge bg-secondary"><?php echo e($row['bus_for']); ?></span></td>
            <td>
                <a href="bus_edit.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>

                <a href="bus_delete.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this bus trip?');">Delete</a>
            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
