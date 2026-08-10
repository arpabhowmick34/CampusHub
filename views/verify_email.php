<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

// The email comes from the SESSION, never from the URL.
// That way nobody can verify someone else's account.
if (!isset($_SESSION['verify_email'])) {
    setMessage("Please register first.", "warning");
    redirect(url("views/register.php"));
}

$email = $_SESSION['verify_email'];

$message = "";

$user = new User();

// "Resend code" button
if (isset($_POST['resend'])) {

    $user->sendVerificationOTP($email);

    setMessage("We sent you a new code.", "info");

    redirect(url("views/verify_email.php"));
}

if (isset($_POST['verify'])) {

    $result = $user->verifyOTP($email, trim($_POST['otp']));

    if ($result == "success") {

        $user->markVerified($email);

        unset($_SESSION['verify_email']);

        setMessage("Email verified! You can login now.", "success");

        redirect(url("views/login.php"));

    } else {
        $message = "Invalid or expired code. Please try again.";
    }
}

$pageTitle = "Verify Email";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-info">

                    <h3 class="text-center mb-0">Verify Your Email</h3>

                </div>

                <div class="card-body">

                    <?php showMessage(); ?>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <p class="text-muted">
                        We sent a 6 digit code to <strong><?php echo e($email); ?></strong>.
                        It expires in 5 minutes.
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Verification Code</label>
                            <input type="text" name="otp" class="form-control" maxlength="6" required>
                        </div>

                        <button type="submit" name="verify" class="btn btn-info w-100">
                            Verify Email
                        </button>

                    </form>

                    <form method="POST" class="mt-2">
                        <button type="submit" name="resend" class="btn btn-link w-100">
                            Didn't get the code? Resend
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
