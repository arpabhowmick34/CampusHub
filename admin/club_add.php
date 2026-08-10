<?php

require_once "../includes/admin_check.php";
require_once "../classes/Club.php";
require_once "../classes/User.php";

$club = new Club();
$user = new User();

$message = "";

$old = array("name" => "", "description" => "", "club_type" => "", "leader_id" => 0);

if (isset($_POST['save'])) {

    $old['name']        = trim($_POST['name']);
    $old['description'] = trim($_POST['description']);
    $old['club_type']   = $_POST['club_type'];
    $old['leader_id']   = (int) $_POST['leader_id'];

    $logo = "";

    if (isset($_FILES['logo']) && $_FILES['logo']['name'] != "") {

        $upload = uploadFile($_FILES['logo'], "items", array("jpg", "jpeg", "png", "gif"), 2);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $logo = $upload;
        }
    }

    if ($message == "") {

        if ($club->create($old['name'], $old['description'], $old['club_type'], $logo, $old['leader_id'])) {

            // make the chosen student a club leader
            if ($old['leader_id'] > 0) {
                $user->setRole($old['leader_id'], "club_leader");
            }

            setMessage("Club created.", "success");

            redirect(url("admin/clubs.php"));
        }

        $message = "Could not create the club.";
    }
}

// list of people who can be made leader
$students = $user->getAllUsers("", "");

$pageTitle = "Add Club";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Add Club</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Club name</label>
        <input type="text" name="name" class="form-control"
               value="<?php echo e($old['name']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required><?php echo e($old['description']); ?></textarea>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Club type</label>
            <select name="club_type" class="form-select" required>
                <option value="">Choose a type</option>
                <?php printOptions(clubTypeList(), $old['club_type']); ?>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Club leader</label>
            <select name="leader_id" class="form-select">
                <option value="0">No leader yet</option>
                <?php while ($s = $students->fetch_assoc()) { ?>
                    <option value="<?php echo e($s['id']); ?>"
                        <?php if ($old['leader_id'] == $s['id']) echo "selected"; ?>>
                        <?php echo e($s['name']); ?> (<?php echo e($s['student_id']); ?>)
                    </option>
                <?php } ?>
            </select>
            <small class="text-muted">The chosen person becomes a club leader.</small>
        </div>

    </div>

    <div class="mb-3">
        <label>Logo <span class="text-muted">(optional)</span></label>
        <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        <small class="text-muted">JPG, PNG or GIF. Max 2 MB.</small>
    </div>

    <button type="submit" name="save" class="btn btn-success">Create Club</button>

    <a href="clubs.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
