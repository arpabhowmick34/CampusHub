<?php

require_once "../includes/auth_check.php";
require_once "../classes/Bus.php";

$bus = new Bus();

$search    = isset($_GET['search'])    ? trim($_GET['search']) : "";
$bus_for   = isset($_GET['bus_for'])   ? $_GET['bus_for']      : "";
$direction = isset($_GET['direction']) ? $_GET['direction']    : "";
$sort      = isset($_GET['sort'])      ? $_GET['sort']         : "time";

$result = $bus->getAll($search, $bus_for, $direction, $sort);

// the notice follows the filter, so teacher buses show a teacher bus
$noticeFor = ($bus_for != "") ? $bus_for : "student";

$next = $bus->getNextDeparture($noticeFor);

$pageTitle = "Bus Schedule";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Bus Schedule</h1>

    <?php if (isAdmin()) { ?>
        <a href="<?php echo url('admin/buses.php'); ?>" class="btn btn-primary">Manage Buses</a>
    <?php } ?>

</div>

<?php showMessage(); ?>

<?php if ($next) { ?>

    <div class="alert alert-<?php echo $next['when'] == 'today' ? 'success' : 'secondary'; ?>">

        <?php if ($next['when'] == "today") { ?>

            <strong>Next <?php echo e($noticeFor); ?> bus leaving campus:</strong>
            <?php echo showTime($next['bus']['departure_time']); ?>
            <span class="badge bg-dark">in <?php echo e(showMinutes($next['minutes'])); ?></span>

        <?php } else { ?>

            <strong>No more <?php echo e($noticeFor); ?> buses today.</strong>
            First bus tomorrow: <?php echo showTime($next['bus']['departure_time']); ?>
            <span class="badge bg-dark">in <?php echo e(showMinutes($next['minutes'])); ?></span>

        <?php } ?>

        <br>

        <small>
            <?php echo e($next['bus']['route_name']); ?>
            (Bus <?php echo e($next['bus']['bus_number']); ?>)
        </small>

    </div>

<?php } ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search a stop, e.g. Naiorpul"
               value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-2">
        <select name="bus_for" class="form-select">
            <option value="">Everyone</option>
            <option value="student" <?php if ($bus_for == "student") echo "selected"; ?>>Students</option>
            <option value="teacher" <?php if ($bus_for == "teacher") echo "selected"; ?>>Teachers</option>
            <option value="staff"   <?php if ($bus_for == "staff")   echo "selected"; ?>>Staff</option>
        </select>
    </div>

    <div class="col-md-2">
        <select name="direction" class="form-select">
            <option value="">Any direction</option>
            <option value="to_campus"   <?php if ($direction == "to_campus")   echo "selected"; ?>>To Campus</option>
            <option value="from_campus" <?php if ($direction == "from_campus") echo "selected"; ?>>From Campus</option>
        </select>
    </div>

    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="time">By arrival</option>
            <option value="departure" <?php if ($sort == "departure") echo "selected"; ?>>By departure</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<p class="text-muted">Showing <?php echo e($result->num_rows); ?> trip(s).</p>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">No bus found for that search.</div>

<?php } ?>

<?php if ($result->num_rows > 0) { ?>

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
            <?php if (isAdmin()) { ?><th style="width:150px;">Action</th><?php } ?>
        </tr>
    </thead>

    <tbody>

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

            <td>
                <span class="badge bg-secondary"><?php echo e($row['bus_for']); ?></span>
            </td>

            <?php if (isAdmin()) { ?>
                <td>
                    <a href="<?php echo url('admin/bus_edit.php?id=' . $row['id']); ?>"
                       class="btn btn-sm btn-outline-primary">Edit</a>

                    <a href="<?php echo url('admin/bus_delete.php?id=' . $row['id']); ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this bus trip?');">Delete</a>
                </td>
            <?php } ?>

        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php } ?>

<?php include("../includes/page_end.php"); ?>
