<?php

require_once "../includes/admin_check.php";
require_once "../classes/Bus.php";

$bus = new Bus();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $bus->getById($id);

if (!$row) {
    setMessage("That bus trip does not exist.", "danger");
    redirect(url("admin/buses.php"));
}

$message = "";

if (isset($_POST['save'])) {

    $route_name     = trim($_POST['route_name']);
    $arrival_time   = $_POST['arrival_time'];
    $departure_time = $_POST['departure_time'];
    $bus_number     = trim($_POST['bus_number']);
    $driver_name    = trim($_POST['driver_name']);
    $bus_for        = $_POST['bus_for'];
    $is_temporary   = isset($_POST['is_temporary']) ? 1 : 0;
    $remarks        = trim($_POST['remarks']);

    if ($arrival_time == "" && $departure_time == "") {

        $message = "Please enter an arrival time, a departure time, or both.";

    } else {

        $ok = $bus->update(
            $id, $route_name, $arrival_time, $departure_time,
            $bus_number, $driver_name, $bus_for, $is_temporary, $remarks
        );

        if ($ok) {
            setMessage("Bus trip updated.", "success");
            redirect(url("admin/buses.php"));
        }

        $message = "Could not update the bus trip.";
    }

    // show what was typed instead of the old values
    $row['route_name']     = $route_name;
    $row['arrival_time']   = $arrival_time;
    $row['departure_time'] = $departure_time;
    $row['bus_number']     = $bus_number;
    $row['driver_name']    = $driver_name;
    $row['bus_for']        = $bus_for;
    $row['is_temporary']   = $is_temporary;
    $row['remarks']        = $remarks;
}

// the time input needs HH:MM but MySQL gives HH:MM:SS
$arrivalBox   = $row['arrival_time']   != "" ? substr($row['arrival_time'], 0, 5)   : "";
$departureBox = $row['departure_time'] != "" ? substr($row['departure_time'], 0, 5) : "";

$pageTitle = "Edit Bus Trip";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Edit Bus Trip</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

    <div class="mb-3">
        <label>Route <span class="text-muted">(write every stop, separated by commas)</span></label>
        <input type="text" name="route_name" class="form-control"
               value="<?php echo e($row['route_name']); ?>" required>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Arrival at campus</label>
            <input type="time" name="arrival_time" class="form-control"
                   value="<?php echo e($arrivalBox); ?>">
        </div>

        <div class="col-md-6 mb-3">
            <label>Departure from campus</label>
            <input type="time" name="departure_time" class="form-control"
                   value="<?php echo e($departureBox); ?>">
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Bus number / type</label>
            <input type="text" name="bus_number" class="form-control"
                   value="<?php echo e($row['bus_number']); ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Driver name <span class="text-muted">(optional)</span></label>
            <input type="text" name="driver_name" class="form-control"
                   value="<?php echo e($row['driver_name']); ?>">
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>This bus is for</label>
            <select name="bus_for" class="form-select">
                <option value="student" <?php if ($row['bus_for'] == "student") echo "selected"; ?>>Students</option>
                <option value="teacher" <?php if ($row['bus_for'] == "teacher") echo "selected"; ?>>Teachers</option>
                <option value="staff"   <?php if ($row['bus_for'] == "staff")   echo "selected"; ?>>Staff</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Remarks <span class="text-muted">(optional)</span></label>
            <input type="text" name="remarks" class="form-control"
                   value="<?php echo e($row['remarks']); ?>">
        </div>

    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_temporary" class="form-check-input" id="temp"
               <?php if ($row['is_temporary'] == 1) echo "checked"; ?>>
        <label class="form-check-label" for="temp">This is a temporary / trial route</label>
    </div>

    <button type="submit" name="save" class="btn btn-primary">Update Bus Trip</button>

    <a href="buses.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
