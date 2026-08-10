<?php

require_once "../includes/auth_check.php";
require_once "../classes/Material.php";

$material = new Material();

$message = "";

$old = array("title" => "", "subject" => "", "department" => "", "semester" => "");

if (isset($_POST['save'])) {

    $old['title']      = trim($_POST['title']);
    $old['subject']    = trim($_POST['subject']);
    $old['department'] = $_POST['department'];
    $old['semester']   = $_POST['semester'];

    // file is required here
    $upload = uploadFile(
        $_FILES['file'],
        "materials",
        array("pdf", "doc", "docx", "ppt", "pptx", "xls", "xlsx", "txt", "zip"),
        10
    );

    if (uploadFailed($upload)) {

        $message = uploadErrorMessage($upload);

    } else {

        $ok = $material->create(
            $old['title'], $old['subject'], $old['department'],
            $old['semester'], $upload, currentUserId()
        );

        if ($ok) {
            setMessage("Material uploaded.", "success");
            redirect(url("views/materials.php"));
        }

        $message = "Could not save the material.";
    }
}

$pageTitle = "Upload Material";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Upload Study Material</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control"
               placeholder="Chapter 3 Notes, Previous Year Question..."
               value="<?php echo e($old['title']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Subject</label>
        <input type="text" name="subject" class="form-control"
               placeholder="Data Structures, Accounting..."
               value="<?php echo e($old['subject']); ?>" required>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Department</label>
            <select name="department" class="form-select" required>
                <option value="">Choose a department</option>
                <?php printOptions(departmentList(), $old['department']); ?>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Semester</label>
            <select name="semester" class="form-select" required>
                <option value="">Choose a semester</option>
                <?php printOptions(semesterList(), $old['semester']); ?>
            </select>
        </div>

    </div>

    <div class="mb-3">
        <label>File</label>
        <input type="file" name="file" class="form-control" required
               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip">
        <small class="text-muted">PDF, Word, PowerPoint, Excel, TXT or ZIP. Max 10 MB.</small>
    </div>

    <button type="submit" name="save" class="btn btn-success">Upload</button>

    <a href="materials.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
