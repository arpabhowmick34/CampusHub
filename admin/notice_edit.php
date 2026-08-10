<?php

require_once "../includes/admin_check.php";
require_once "../classes/Notice.php";

$notice = new Notice();

// which notice are we editing
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $notice->getById($id);

// bad id in the URL
if (!$row) {
    setMessage("That notice does not exist.", "danger");
    redirect(url("admin/notices.php"));
}

$message = "";

if (isset($_POST['save'])) {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $department  = $_POST['department'];

    // keep the old file unless a new one is uploaded
    $fileName = $row['file'];

    if (isset($_FILES['file']) && $_FILES['file']['name'] != "") {

        $upload = uploadFile($_FILES['file'], "notices", array("pdf", "doc", "docx", "jpg", "png"), 5);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $fileName = $upload;
        }
    }

    if ($message == "") {

        if ($notice->update($id, $title, $description, $department, $fileName)) {

            setMessage("Notice updated.", "success");

            redirect(url("admin/notices.php"));

        } else {
            $message = "Could not update the notice.";
        }
    }

    // Show what the user just typed instead of the old values.
    $row['title']       = $title;
    $row['description'] = $description;
    $row['department']  = $department;
}

$pageTitle = "Edit Notice";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Edit Notice</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               value="<?php echo e($row['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="5" required><?php echo e($row['description']); ?></textarea>
    </div>

    <div class="mb-3">
        <label>Department</label>
        <select name="department" class="form-select" required>
            <?php printOptions(departmentList(), $row['department']); ?>
        </select>
    </div>

    <div class="mb-3">

        <label>Attachment</label>

        <?php if ($row['file'] != "") { ?>
            <div class="mb-2">
                <a href="<?php echo url('uploads/notices/' . $row['file']); ?>" target="_blank">
                    Current file
                </a>
            </div>
        <?php } ?>

        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
        <small class="text-muted">Leave empty to keep the current file.</small>

    </div>

    <button type="submit" name="save" class="btn btn-primary">Update Notice</button>

    <a href="notices.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
