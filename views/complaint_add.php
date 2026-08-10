<?php

require_once "../includes/auth_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$message = "";

$old = array("title" => "", "category" => "", "description" => "");

if (isset($_POST['save'])) {

    $old['title']       = trim($_POST['title']);
    $old['category']    = $_POST['category'];
    $old['description'] = trim($_POST['description']);

    // The user id comes from the SESSION, never from the form.
    if ($complaint->create(currentUserId(), $old['title'], $old['category'], $old['description'])) {

        setMessage("Complaint submitted. The admin will review it.", "success");

        redirect(url("views/complaints.php"));
    }

    $message = "Could not submit your complaint.";
}

$pageTitle = "New Complaint";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Submit a Complaint</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               placeholder="Short summary of the problem"
               value="<?php echo e($old['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category" class="form-select" required>
            <option value="">Choose a category</option>
            <?php printOptions(complaintCategoryList(), $old['category']); ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Describe the problem</label>
        <textarea name="description" class="form-control" rows="6" required><?php echo e($old['description']); ?></textarea>
    </div>

    <button type="submit" name="save" class="btn btn-success">Submit Complaint</button>

    <a href="complaints.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
