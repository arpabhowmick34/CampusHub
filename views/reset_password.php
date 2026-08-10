<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

// reset_email is only set by verify_otp.php after the code was correct.
// we do not take the email from the form, because that can be edited.
if (!isset($_SESSION['reset_email'])) {
    setMessage("Please verify your code first.", "warning");
    redirect(url("views/forgot_password.php"));
}

$email = $_SESSION['reset_email'];

$message = "";

if (isset($_POST['reset'])) {

    $password = $_POST['password'];

    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {

        $message = "The two passwords do not match.";

    } else {

        $user = new User();

        $result = $user->resetPassword($email, $password);

        if ($result == "success") {

            // clear it so this page cannot be used again
            unset($_SESSION['reset_email']);

            setMessage("Password reset successfully. Please login.", "success");

            redirect(url("views/login.php"));

        } else {
            // password rule errors
            $message = $user->errorMessage($result);
        }
    }
}

$pageTitle = "Reset Password";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h3 class="text-center mb-0">Reset Password</h3>

                </div>

                <div class="card-body">

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <p class="text-muted">
                        Setting a new password for <strong><?php echo e($email); ?></strong>
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <small class="text-muted">
                                At least 8 characters, with an uppercase letter, a lowercase letter and a number.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" name="reset" class="btn btn-success w-100">
                            Reset Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
