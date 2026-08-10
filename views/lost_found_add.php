<?php

require_once "../includes/auth_check.php";
require_once "../classes/LostFound.php";

$item = new LostFound();

$message = "";

$old = array("item_name" => "", "description" => "", "type" => "lost",
             "location" => "", "item_date" => "");

if (isset($_POST['save'])) {

    $old['item_name']   = trim($_POST['item_name']);
    $old['description'] = trim($_POST['description']);
    $old['type']        = $_POST['type'];
    $old['location']    = trim($_POST['location']);
    $old['item_date']   = $_POST['item_date'];

    $imageName = "";

    // photo is optional
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {

        $upload = uploadFile($_FILES['image'], "items", array("jpg", "jpeg", "png", "gif"), 3);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $imageName = $upload;
        }
    }

    if ($message == "") {

        $ok = $item->create(
            currentUserId(), $old['item_name'], $old['description'],
            $old['type'], $old['location'], $old['item_date'], $imageName
        );

        if ($ok) {
            setMessage("Item posted.", "success");
            redirect(url("views/lost_found.php"));
        }

        $message = "Could not post the item.";
    }
}

$pageTitle = "Post an Item";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Post a Lost or Found Item</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Is this item lost or found?</label>
        <select name="type" class="form-select" required>
            <option value="lost"  <?php if ($old['type'] == "lost")  echo "selected"; ?>>I LOST this item</option>
            <option value="found" <?php if ($old['type'] == "found") echo "selected"; ?>>I FOUND this item</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Item name</label>
        <input type="text" name="item_name" class="form-control"
               placeholder="Black wallet, Student ID card, Water bottle..."
               value="<?php echo e($old['item_name']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required><?php echo e($old['description']); ?></textarea>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Place</label>
            <input type="text" name="location" class="form-control"
                   placeholder="Library 2nd floor, Bus 11-0900..."
                   value="<?php echo e($old['location']); ?>">
        </div>

        <div class="col-md-6 mb-3">
            <label>Date</label>
            <input type="date" name="item_date" class="form-control"
                   value="<?php echo e($old['item_date']); ?>">
        </div>

    </div>

    <div class="mb-3">
        <label>Photo <span class="text-muted">(optional)</span></label>
        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        <small class="text-muted">JPG, PNG or GIF. Max 3 MB.</small>
    </div>

    <button type="submit" name="save" class="btn btn-success">Post Item</button>

    <a href="lost_found.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
