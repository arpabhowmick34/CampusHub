<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

$message = "";

$email = "";

if (isset($_POST['sendOtp'])) {

    $email = trim($_POST['email']);

    $user = new User();

    $result = $user->sendOTP($email);

    if ($result == "success") {

        // Remember which email asked for the reset.
        // Step 2 (verify_otp.php) reads it from here, not from the URL.
        $_SESSION['otp_email'] = $email;

        setMessage("We sent a 6 digit code to your email.", "info");

        redirect(url("views/verify_otp.php"));

    } else {
        $message = $user->errorMessage($result);
    }
}

$pageTitle = "Forgot Password";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h3 class="text-center mb-0">Forgot Password</h3>

                </div>

                <div class="card-body">

                    <?php showMessage(); ?>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <p class="text-muted">
                        Enter your email and we will send you a code to reset your password.
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo e($email); ?>" required>
                        </div>

                        <button type="submit" name="sendOtp" class="btn btn-warning w-100">
                            Send Code
                        </button>

                        <div class="text-center mt-3">
                            <a href="login.php">Back to Login</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
