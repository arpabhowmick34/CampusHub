<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

// forgot_password.php must run first
if (!isset($_SESSION['otp_email'])) {
    setMessage("Please enter your email first.", "warning");
    redirect(url("views/forgot_password.php"));
}

$email = $_SESSION['otp_email'];

$message = "";

if (isset($_POST['verify'])) {

    $user = new User();

    $result = $user->verifyOTP($email, trim($_POST['otp']));

    if ($result == "success") {

        // only set this after the code is correct.
        // reset_password.php will not run without it.
        $_SESSION['reset_email'] = $email;

        unset($_SESSION['otp_email']);

        redirect(url("views/reset_password.php"));

    } else {
        $message = "Invalid or expired code!";
    }
}

$pageTitle = "Verify OTP";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-info">

                    <h3 class="text-center mb-0">Verify Code</h3>

                </div>

                <div class="card-body">

                    <?php showMessage(); ?>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <p class="text-muted">
                        Code sent to <strong><?php echo e($email); ?></strong>.
                        It expires in 5 minutes.
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label>OTP</label>
                            <input type="text" name="otp" class="form-control" maxlength="6" required>
                        </div>

                        <button type="submit" name="verify" class="btn btn-info w-100">
                            Verify Code
                        </button>

                        <div class="text-center mt-3">
                            <a href="forgot_password.php">Use a different email</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
