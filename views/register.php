<?php

require_once "../includes/functions.php";
require_once "../classes/User.php";

// Already logged in? No need to register.
if (isLoggedIn()) {
    redirect(url("views/dashboard.php"));
}

$message = "";

// keep what was typed so the form is not empty after an error
$old = array("name" => "", "student_id" => "", "department" => "", "email" => "", "phone" => "");

if (isset($_POST['register'])) {

    $old['name']       = trim($_POST['name']);
    $old['student_id'] = trim($_POST['student_id']);
    $old['department'] = trim($_POST['department']);
    $old['email']      = trim($_POST['email']);
    $old['phone']      = trim($_POST['phone']);

    $user = new User();

    $result = $user->register(
        $old['name'],
        $old['student_id'],
        $old['department'],
        $old['email'],
        $old['phone'],
        $_POST['password']
    );

    if ($result === true) {

        setMessage("Registration successful! You can login now.", "success");

        redirect(url("views/login.php"));

    } else {
        // turn the error word into a message
        $message = $user->errorMessage($result);
    }
}

$pageTitle = "Register";

include("../includes/header.php");

?>

<div class="container auth-page">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3 class="text-center mb-0">Student Registration</h3>

                </div>

                <div class="card-body">

                    <?php showMessage(); ?>

                    <?php if ($message != "") { ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?php echo e($old['name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Student ID</label>
                            <input type="text" name="student_id" class="form-control"
                                   value="<?php echo e($old['student_id']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Department</label>
                            <input type="text" name="department" class="form-control"
                                   value="<?php echo e($old['department']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo e($old['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?php echo e($old['phone']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <small class="text-muted">
                                At least 8 characters, with an uppercase letter, a lowercase letter and a number.
                            </small>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary w-100">
                            Register
                        </button>

                        <hr>

                        <div class="text-center">
                            <p class="mb-2">Already have an account?</p>
                            <a href="login.php" class="btn btn-outline-success w-100">Login</a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
