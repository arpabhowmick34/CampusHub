<?php

require_once "../includes/admin_check.php";
require_once "../classes/Club.php";
require_once "../classes/User.php";

$club = new Club();
$user = new User();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$row = $club->getById($id);

if (!$row) {
    setMessage("That club does not exist.", "danger");
    redirect(url("admin/clubs.php"));
}

$message = "";

// remember the old leader so we can change their role if replaced
$oldLeaderId = $row['leader_id'];

if (isset($_POST['save'])) {

    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $club_type   = $_POST['club_type'];
    $leader_id   = (int) $_POST['leader_id'];

    $logo = $row['logo'];

    if (isset($_FILES['logo']) && $_FILES['logo']['name'] != "") {

        $upload = uploadFile($_FILES['logo'], "items", array("jpg", "jpeg", "png", "gif"), 2);

        if (uploadFailed($upload)) {
            $message = uploadErrorMessage($upload);
        } else {
            $logo = $upload;
        }
    }

    if ($message == "") {

        if ($club->update($id, $name, $description, $club_type, $logo, $leader_id)) {

            // leader changed, so fix both roles
            if ($oldLeaderId != $leader_id) {

                // old leader becomes a student again, unless they are admin
                // or still lead another club
                if ($oldLeaderId > 0) {

                    $oldPerson = $user->getProfile($oldLeaderId);

                    if ($oldPerson && $oldPerson['role'] == "club_leader" && !$club->getClubByLeader($oldLeaderId)) {
                        $user->setRole($oldLeaderId, "student");
                    }
                }

                if ($leader_id > 0) {

                    $newPerson = $user->getProfile($leader_id);

                    // do not downgrade an admin
                    if ($newPerson && $newPerson['role'] != "admin") {
                        $user->setRole($leader_id, "club_leader");
                    }
                }
            }

            setMessage("Club updated.", "success");

            redirect(url("admin/clubs.php"));
        }

        $message = "Could not update the club.";
    }

    $row['name']        = $name;
    $row['description'] = $description;
    $row['club_type']   = $club_type;
    $row['leader_id']   = $leader_id;
}

$students = $user->getAllUsers("", "");

$pageTitle = "Edit Club";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Edit Club</h1>

<?php if ($message != "") { ?>
    <div class="alert alert-danger"><?php echo e($message); ?></div>
<?php } ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Club name</label>
        <input type="text" name="name" class="form-control"
               value="<?php echo e($row['name']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required><?php echo e($row['description']); ?></textarea>
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label>Club type</label>
            <select name="club_type" class="form-select" required>
                <?php printOptions(clubTypeList(), $row['club_type']); ?>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label>Club leader</label>
            <select name="leader_id" class="form-select">
                <option value="0">No leader</option>
                <?php while ($s = $students->fetch_assoc()) { ?>
                    <option value="<?php echo e($s['id']); ?>"
                        <?php if ($row['leader_id'] == $s['id']) echo "selected"; ?>>
                        <?php echo e($s['name']); ?> (<?php echo e($s['student_id']); ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

    </div>

    <div class="mb-3">

        <label>Logo</label>

        <?php if ($row['logo'] != "") { ?>
            <div class="mb-2">
                <img src="<?php echo url('uploads/items/' . $row['logo']); ?>"
                     style="height:80px;" class="rounded" alt="Current logo">
            </div>
        <?php } ?>

        <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        <small class="text-muted">Leave empty to keep the current logo.</small>

    </div>

    <button type="submit" name="save" class="btn btn-primary">Update Club</button>

    <a href="clubs.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
