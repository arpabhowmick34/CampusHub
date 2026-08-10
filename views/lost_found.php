<?php

require_once "../includes/auth_check.php";
require_once "../classes/LostFound.php";

$item = new LostFound();

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$type   = isset($_GET['type'])   ? $_GET['type']         : "";
$status = isset($_GET['status']) ? $_GET['status']       : "";

$result = $item->getAll($search, $type, $status);

$pageTitle = "Lost & Found";

include("../includes/page_start.php");

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1 class="mb-0">Lost &amp; Found</h1>

    <a href="lost_found_add.php" class="btn btn-success">+ Post an Item</a>

</div>

<?php showMessage(); ?>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search item or place..." value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="">Lost and Found</option>
            <option value="lost"  <?php if ($type == "lost")  echo "selected"; ?>>Lost items</option>
            <option value="found" <?php if ($type == "found") echo "selected"; ?>>Found items</option>
        </select>
    </div>

    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Any status</option>
            <option value="open"    <?php if ($status == "open")    echo "selected"; ?>>Still open</option>
            <option value="claimed" <?php if ($status == "claimed") echo "selected"; ?>>Claimed</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<?php if ($result->num_rows == 0) { ?>

    <div class="alert alert-info">No items found.</div>

<?php } ?>

<div class="row g-3">

<?php while ($row = $result->fetch_assoc()) { ?>

    <div class="col-md-6 col-lg-4">

        <div class="card h-100 shadow-sm">

            <?php if ($row['image'] != "") { ?>
                <img src="<?php echo url('uploads/items/' . $row['image']); ?>"
                     class="card-img-top"
                     style="height:180px; object-fit:cover;"
                     alt="<?php echo e($row['item_name']); ?>">
            <?php } ?>

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <h5 class="mb-0"><?php echo e($row['item_name']); ?></h5>

                    <span class="badge bg-<?php echo $row['type'] == 'lost' ? 'danger' : 'success'; ?>">
                        <?php echo e(ucfirst($row['type'])); ?>
                    </span>

                </div>

                <?php if ($row['status'] == "claimed") { ?>
                    <span class="badge bg-secondary mb-2">Claimed</span>
                <?php } ?>

                <p class="text-muted small mb-2"><?php echo nl2br(e($row['description'])); ?></p>

                <div class="small text-muted mb-2">
                    <?php if ($row['location'] != "") { ?>
                        Place: <?php echo e($row['location']); ?><br>
                    <?php } ?>

                    <?php if ($row['item_date'] != "") { ?>
                        Date: <?php echo showDate($row['item_date']); ?><br>
                    <?php } ?>

                    Posted by <?php echo e($row['owner_name']); ?>
                    <?php if ($row['owner_phone'] != "") { ?>
                        &bull; <?php echo e($row['owner_phone']); ?>
                    <?php } ?>
                </div>

                <?php
                // only the owner or admin sees these buttons.
                // each page checks it again.
                if ($row['user_id'] == currentUserId() || isAdmin()) {
                ?>

                    <?php if ($row['status'] == "open") { ?>
                        <a href="lost_found_claim.php?id=<?php echo e($row['id']); ?>"
                           class="btn btn-sm btn-outline-success"
                           onclick="return confirm('Mark this item as claimed?');">Mark Claimed</a>
                    <?php } ?>

                    <a href="lost_found_edit.php?id=<?php echo e($row['id']); ?>"
                       class="btn btn-sm btn-outline-primary">Edit</a>

                    <a href="lost_found_delete.php?id=<?php echo e($row['id']); ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this item?');">Delete</a>

                <?php } ?>

            </div>

        </div>

    </div>

<?php } ?>

</div>

<?php include("../includes/page_end.php"); ?>
