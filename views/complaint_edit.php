<?php

require_once "../includes/auth_check.php";
require_once "../classes/Complaint.php";

$complaint = new Complaint();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $complaint->getById($id);

if (!$row) {
    setMessage("That complaint does not exist.", "danger");
    redirect(url("views/complaints.php"));
}

// permission check must be here in PHP.
// hiding the Edit button is not enough, anyone can type the URL.
if ($row['user_id'] != currentUserId()) {
    setMessage("You can only edit your own complaints.", "danger");
    redirect(url("views/complaints.php"));
}

// student cannot edit it once the admin started working on it
if ($row['status'] != "pending") {
    setMessage("This complaint is already being handled and cannot be edited.", "warning");
    redirect(url("views/complaints.php"));
}

$message = "";

if (isset($_POST['save'])) {

    $title       = trim($_POST['title']);
    $category    = $_POST['category'];
    $description = trim($_POST['description']);

    if ($complaint->update($id, $title, $category, $description)) {

        setMessage("Complaint updated.", "success");

        redirect(url("views/complaints.php"));
    }

    $message = "Could not update the complaint.";

    $row['title']       = $title;
    $row['category']    = $category;
    $row['description'] = $description;
}

$pageTitle = "Edit Complaint";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Edit Complaint</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               value="<?php echo e($row['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category" class="form-select" required>
            <?php printOptions(complaintCategoryList(), $row['category']); ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Describe the problem</label>
        <textarea name="description" class="form-control" rows="6" required><?php echo e($row['description']); ?></textarea>
    </div>

    <button type="submit" name="save" class="btn btn-primary">Update Complaint</button>

    <a href="complaints.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
