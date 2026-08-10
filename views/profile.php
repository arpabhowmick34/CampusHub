<?php

require_once "../includes/auth_check.php";
require_once "../classes/User.php";

$user = new User();

$id = currentUserId();

$message = "";
$messageType = "danger";


// update name / department / phone
if (isset($_POST['updateProfile'])) {

    $name       = trim($_POST['name']);
    $department = trim($_POST['department']);
    $phone      = trim($_POST['phone']);

    $result = $user->updateProfile($id, $name, $department, $phone);

    if ($result == "success") {

        // navbar reads the name from the session, so update it too
        $_SESSION['user']['name'] = $name;

        setMessage("Profile updated.", "success");

        redirect(url("views/profile.php"));

    } else {
        $message = "Could not update your profile.";
    }
}


// deletes a photo file from uploads/profiles/
// basename() makes sure the name cannot point outside that folder
function deleteProfilePhoto($fileName)
{
    if ($fileName == "") {
        return;
    }

    $path = __DIR__ . "/../uploads/profiles/" . basename($fileName);

    if (file_exists($path)) {
        unlink($path);
    }
}


// upload profile picture
if (isset($_POST['uploadPhoto'])) {

    $result = uploadFile(
        $_FILES['photo'],
        "profiles",
        array("jpg", "jpeg", "png", "gif"),
        2
    );

    if (uploadFailed($result)) {

        $message = uploadErrorMessage($result);

    } else {

        // remove the old picture, otherwise it stays on the server forever
        $before = $user->getProfile($id);

        $user->updateProfileImage($id, $result);

        deleteProfilePhoto($before['profile_image']);

        setMessage("Profile picture updated.", "success");

        redirect(url("views/profile.php"));
    }
}


// remove profile picture
if (isset($_POST['removePhoto'])) {

    $before = $user->getProfile($id);

    if ($before['profile_image'] == "") {

        setMessage("You do not have a profile picture.", "info");

    } else {

        $user->removeProfileImage($id);

        deleteProfilePhoto($before['profile_image']);

        setMessage("Profile picture removed.", "success");
    }

    redirect(url("views/profile.php"));
}


// change password
if (isset($_POST['changePassword'])) {

    $result = $user->changePassword(
        $id,
        $_POST['current_password'],
        $_POST['new_password']
    );

    if ($result == "success") {

        setMessage("Password changed.", "success");

        redirect(url("views/profile.php"));

    } else {
        $message = $user->errorMessage($result);
    }
}


// load the profile after the updates so the form shows new data
$profile = $user->getProfile($id);

$pageTitle = "My Profile";

include("../includes/page_start.php");

?>


        <h1 class="mb-4">My Profile</h1>

        <?php showMessage(); ?>

        <?php if ($message != "") { ?>
            <div class="alert alert-<?php echo e($messageType); ?>"><?php echo e($message); ?></div>
        <?php } ?>

        <div class="row g-4">

            <!-- ---------- Left: picture ---------- -->
            <div class="col-md-4">

                <div class="card shadow-sm">

                    <div class="card-body text-center">

                        <?php if ($profile['profile_image'] != "") { ?>

                            <img src="<?php echo url('uploads/profiles/' . $profile['profile_image']); ?>"
                                 class="profile-photo mb-3"
                                 alt="Profile picture">

                        <?php } else { ?>

                            <div class="profile-photo mb-3 mx-auto bg-secondary d-flex align-items-center justify-content-center">
                                <span class="text-white fs-1">
                                    <?php echo e(strtoupper(substr($profile['name'], 0, 1))); ?>
                                </span>
                            </div>

                        <?php } ?>

                        <h5 class="mb-0"><?php echo e($profile['name']); ?></h5>

                        <p class="text-muted">
                            <span class="badge bg-primary"><?php echo e($profile['role']); ?></span>
                        </p>

                        <?php if ($profile['profile_image'] != "") { ?>

                            <form method="POST" class="mb-2">
                                <button type="submit" name="removePhoto"
                                        class="btn btn-outline-danger w-100"
                                        onclick="return confirm('Remove your profile picture?');">
                                    Remove Photo
                                </button>
                            </form>

                        <?php } ?>

                        <form method="POST" enctype="multipart/form-data">

                            <input type="file" name="photo" class="form-control mb-2"
                                   accept=".jpg,.jpeg,.png,.gif" required>

                            <button type="submit" name="uploadPhoto" class="btn btn-outline-primary w-100">
                                <?php echo $profile['profile_image'] != "" ? "Change Photo" : "Upload Photo"; ?>
                            </button>

                            <small class="text-muted">JPG, PNG or GIF. Max 2 MB.</small>

                        </form>

                    </div>

                </div>

            </div>

            <!-- ---------- Right: details + password ---------- -->
            <div class="col-md-8">

                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-white"><strong>Edit Details</strong></div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label>Full Name</label>
                                <input type="text" name="name" class="form-control"
                                       value="<?php echo e($profile['name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Department</label>
                                <input type="text" name="department" class="form-control"
                                       value="<?php echo e($profile['department']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control"
                                       value="<?php echo e($profile['phone']); ?>" required>
                            </div>

                            <!-- Student ID and Email cannot be changed by the student -->
                            <div class="mb-3">
                                <label>Student ID</label>
                                <input type="text" class="form-control"
                                       value="<?php echo e($profile['student_id']); ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="text" class="form-control"
                                       value="<?php echo e($profile['email']); ?>" disabled>
                            </div>

                            <button type="submit" name="updateProfile" class="btn btn-primary">
                                Save Changes
                            </button>

                        </form>

                    </div>

                </div>

                <div class="card shadow-sm">

                    <div class="card-header bg-white"><strong>Change Password</strong></div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label>Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                                <small class="text-muted">
                                    At least 8 characters, with an uppercase letter, a lowercase letter and a number.
                                </small>
                            </div>

                            <button type="submit" name="changePassword" class="btn btn-warning">
                                Change Password
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    <?php include("../includes/page_end.php"); ?>
