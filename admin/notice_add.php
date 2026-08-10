<?php

require_once "../includes/admin_check.php";
require_once "../classes/Notice.php";

$notice = new Notice();

$message = "";

$old = array("title" => "", "description" => "", "department" => "");

if (isset($_POST['save'])) {

    $old['title']       = trim($_POST['title']);
    $old['description'] = trim($_POST['description']);
    $old['department']  = $_POST['department'];

    $fileName = "";

    // file is optional, so only upload if one was chosen
    if (isset($_FILES['file']) && $_FILES['file']['name'] != "") {

        $upload = uploadFile($_FILES['file'], "notices", array("pdf", "doc", "docx", "jpg", "png"), 5);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $fileName = $upload;
        }
    }

    if ($message == "") {

        if ($notice->create($old['title'], $old['description'], $old['department'], $fileName, currentUserId())) {

            setMessage("Notice added.", "success");

            redirect(url("admin/notices.php"));

        } else {
            $message = "Could not save the notice.";
        }
    }
}

$pageTitle = "Add Notice";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Add Notice</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               value="<?php echo e($old['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="5" required><?php echo e($old['description']); ?></textarea>
    </div>

    <div class="mb-3">
        <label>Department</label>
        <select name="department" class="form-select" required>
            <option value="">Choose a department</option>
            <?php printOptions(departmentList(), $old['department']); ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Attachment <span class="text-muted">(optional)</span></label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
        <small class="text-muted">PDF, DOC, DOCX, JPG or PNG. Max 5 MB.</small>
    </div>

    <button type="submit" name="save" class="btn btn-success">Save Notice</button>

    <a href="notices.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
