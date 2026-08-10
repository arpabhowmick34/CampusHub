<?php

require_once "../includes/admin_check.php";
require_once "../classes/Bus.php";

$bus = new Bus();

$message = "";

$old = array(
    "route_name" => "", "arrival_time" => "", "departure_time" => "",
    "bus_number" => "", "driver_name" => "", "bus_for" => "student",
    "is_temporary" => 0, "remarks" => ""
);

if (isset($_POST['save'])) {

    $old['route_name']     = trim($_POST['route_name']);
    $old['arrival_time']   = $_POST['arrival_time'];
    $old['departure_time'] = $_POST['departure_time'];
    $old['bus_number']     = trim($_POST['bus_number']);
    $old['driver_name']    = trim($_POST['driver_name']);
    $old['bus_for']        = $_POST['bus_for'];
    $old['is_temporary']   = isset($_POST['is_temporary']) ? 1 : 0;
    $old['remarks']        = trim($_POST['remarks']);

    // a trip needs at least one time
    if ($old['arrival_time'] == "" && $old['departure_time'] == "") {

        $message = "Please enter an arrival time, a departure time, or both.";

    } else {

        $ok = $bus->create(
            $old['route_name'], $old['arrival_time'], $old['departure_time'],
            $old['bus_number'], $old['driver_name'], $old['bus_for'],
            $old['is_temporary'], $old['remarks']
        );

        if ($ok) {
            setMessage("Bus trip added.", "success");
            redirect(url("admin/buses.php"));
        }

        $message = "Could not save the bus trip.";
    }
}

$pageTitle = "Add Bus Trip";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Add Bus Trip</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

    <div class="mb-3">
        <label>Route <span class="text-muted">(write every stop, separated by commas)</span></label>
        <input type="text" name="route_name" class="form-control"
               placeholder="Rikabibazar, Kumarpara, Shahi Eidgah, Tilagarh, Campus"
               value="<?php echo e($old['route_name']); ?>" required>
        <small class="text-muted">Students search by stop name, so spelling matters.</small>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Arrival at campus</label>
            <input type="time" name="arrival_time" class="form-control"
                   value="<?php echo e($old['arrival_time']); ?>">
            <small class="text-muted">Leave empty if this trip only leaves campus.</small>
        </div>

        <div class="col-md-6 mb-3">
            <label>Departure from campus</label>
            <input type="time" name="departure_time" class="form-control"
                   value="<?php echo e($old['departure_time']); ?>">
            <small class="text-muted">Leave empty if this trip only comes to campus.</small>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Bus number / type</label>
            <input type="text" name="bus_number" class="form-control"
                   placeholder="11-0900 or New-2 or BRTC Double-decker"
                   value="<?php echo e($old['bus_number']); ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Driver name <span class="text-muted">(optional)</span></label>
            <input type="text" name="driver_name" class="form-control"
                   value="<?php echo e($old['driver_name']); ?>">
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>This bus is for</label>
            <select name="bus_for" class="form-select">
                <option value="student" <?php if ($old['bus_for'] == "student") echo "selected"; ?>>Students</option>
                <option value="teacher" <?php if ($old['bus_for'] == "teacher") echo "selected"; ?>>Teachers</option>
                <option value="staff"   <?php if ($old['bus_for'] == "staff")   echo "selected"; ?>>Staff</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Remarks <span class="text-muted">(optional)</span></label>
            <input type="text" name="remarks" class="form-control"
                   value="<?php echo e($old['remarks']); ?>">
        </div>

    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_temporary" class="form-check-input" id="temp"
               <?php if ($old['is_temporary'] == 1) echo "checked"; ?>>
        <label class="form-check-label" for="temp">This is a temporary / trial route</label>
    </div>

    <button type="submit" name="save" class="btn btn-success">Save Bus Trip</button>

    <a href="buses.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
