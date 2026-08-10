<?php

require_once "includes/functions.php";

// if already logged in go to dashboard
if (isLoggedIn()) {
    redirect(url("views/dashboard.php"));
}

$pageTitle = "Home";

include("includes/header.php");

?>

<div class="container mt-5">

    <div class="text-center">

        <h1 class="display-4">CampusHub Pro</h1>

        <p class="lead text-muted">Smart University Management Platform</p>

        <div class="mt-4">

            <a href="<?php echo url('views/register.php'); ?>" class="btn btn-primary btn-lg me-2">
                Register
            </a>

            <a href="<?php echo url('views/login.php'); ?>" class="btn btn-success btn-lg">
                Login
            </a>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>
