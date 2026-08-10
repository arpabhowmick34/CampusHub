<?php

require_once "../includes/auth_check.php";
require_once "../classes/LostFound.php";

$item = new LostFound();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $item->getById($id);

if (!$row) {
    setMessage("That item does not exist.", "danger");
    redirect(url("views/lost_found.php"));
}

// only the owner or an admin
if ($row['user_id'] != currentUserId() && !isAdmin()) {
    setMessage("You can only edit your own posts.", "danger");
    redirect(url("views/lost_found.php"));
}

$message = "";

if (isset($_POST['save'])) {

    $item_name   = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $type        = $_POST['type'];
    $location    = trim($_POST['location']);
    $item_date   = $_POST['item_date'];

    // keep the old photo unless a new one is chosen
    $imageName = $row['image'];

    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {

        $upload = uploadFile($_FILES['image'], "items", array("jpg", "jpeg", "png", "gif"), 3);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $imageName = $upload;
        }
    }

    if ($message == "") {

        if ($item->update($id, $item_name, $description, $type, $location, $item_date, $imageName)) {

            setMessage("Item updated.", "success");

            redirect(url("views/lost_found.php"));
        }

        $message = "Could not update the item.";
    }

    $row['item_name']   = $item_name;
    $row['description'] = $description;
    $row['type']        = $type;
    $row['location']    = $location;
    $row['item_date']   = $item_date;
}

$pageTitle = "Edit Item";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Edit Item</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Is this item lost or found?</label>
        <select name="type" class="form-select" required>
            <option value="lost"  <?php if ($row['type'] == "lost")  echo "selected"; ?>>I LOST this item</option>
            <option value="found" <?php if ($row['type'] == "found") echo "selected"; ?>>I FOUND this item</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Item name</label>
        <input type="text" name="item_name" class="form-control"
               value="<?php echo e($row['item_name']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required><?php echo e($row['description']); ?></textarea>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Place</label>
            <input type="text" name="location" class="form-control"
                   value="<?php echo e($row['location']); ?>">
        </div>

        <div class="col-md-6 mb-3">
            <label>Date</label>
            <input type="date" name="item_date" class="form-control"
                   value="<?php echo e($row['item_date']); ?>">
        </div>

    </div>

    <div class="mb-3">

        <label>Photo</label>

        <?php if ($row['image'] != "") { ?>
            <div class="mb-2">
                <img src="<?php echo url('uploads/items/' . $row['image']); ?>"
                     style="height:120px; object-fit:cover;" class="rounded" alt="Current photo">
            </div>
        <?php } ?>

        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        <small class="text-muted">Leave empty to keep the current photo.</small>

    </div>

    <button type="submit" name="save" class="btn btn-primary">Update Item</button>

    <a href="lost_found.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
