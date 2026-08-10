<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

if (isLoggedIn()) {
    redirect(url("views/dashboard.php"));
}

$message = "";

$email = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);

    $user = new User();

    $result = $user->login($email, $_POST['password']);

    // login() gives the user row when it works
    if (is_array($result)) {

        // keep only what is needed, not the password
        $_SESSION['user'] = array(
            "id"    => $result['id'],
            "name"  => $result['name'],
            "email" => $result['email'],
            "role"  => $result['role']
        );

        redirect(url("views/dashboard.php"));

    } else {
        $message = $user->errorMessage($result);
    }
}

$pageTitle = "Login";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h3 class="text-center mb-0">Login</h3>

                </div>

                <div class="card-body">

                    <?php showMessage(); ?>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo e($email); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-success w-100">
                            Login
                        </button>

                        <div class="text-center mt-3">
                            <a href="forgot_password.php" class="fw-bold">Forgot Password?</a>
                        </div>

                        <hr>

                        <div class="text-center">
                            <p class="mb-2">Don't have an account?</p>
                            <a href="register.php" class="btn btn-outline-primary w-100">Register Now</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
