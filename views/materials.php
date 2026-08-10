<?php

require_once "../includes/auth_check.php";
require_once "../classes/Material.php";

$material = new Material();

$search     = isset($_GET['search'])     ? trim($_GET['search']) : "";
$department = isset($_GET['department']) ? $_GET['department']   : "";
$semester   = isset($_GET['semester'])   ? $_GET['semester']     : "";
$sort       = isset($_GET['sort'])       ? $_GET['sort']         : "newest";

$result = $material->getAll($search, $department, $semester, $sort);

$pageTitle = "Study Materials";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Study Materials</h1>

    <a href="material_upload.php" class="btn btn-success">+ Upload Material</a>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search title or subject..." value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-2">
        <select name="department" class="form-select">
            <option value="">All Departments</option>
            <?php printOptions(departmentList(), $department); ?>
        </select>
    </div>

    <div class="col-md-2">
        <select name="semester" class="form-select">
            <option value="">All Semesters</option>
            <?php printOptions(semesterList(), $semester); ?>
        </select>
    </div>

    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="newest">Newest</option>
            <option value="popular" <?php if ($sort == "popular") echo "selected"; ?>>Most downloaded</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">No study materials found.</div>

<?php } ?>

<?php if ($result->num_rows > 0) { ?>

<div class="card shadow-sm">

<div class="table-responsive">

<table class="table table-hover mb-0 align-middle">

    <thead class="table-light">
        <tr>
            <th>Title</th>
            <th>Subject</th>
            <th>Department</th>
            <th>Semester</th>
            <th>Uploaded by</th>
            <th>Downloads</th>
            <th style="width:170px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo e($row['title']); ?></td>
            <td><?php echo e($row['subject']); ?></td>
            <td><span class="badge bg-primary"><?php echo e($row['department']); ?></span></td>
            <td><?php echo e($row['semester']); ?></td>
            <td class="text-muted"><?php echo e($row['uploader_name']); ?></td>
            <td><span class="badge bg-secondary"><?php echo e($row['download_count']); ?></span></td>
            <td>

                <a href="download.php?id=<?php echo e($row['id']); ?>"
                   class="btn btn-sm btn-outline-success">Download</a>

                <?php if ($row['uploaded_by'] == currentUserId() || isAdmin()) { ?>
                    <a href="material_delete.php?id=<?php echo e($row['id']); ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this material?');">Delete</a>
                <?php } ?>

            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php } ?>

<?php include("../includes/page_end.php"); ?>
