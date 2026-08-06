<?php

session_start();

require_once "../classes/User.php";

$message = "";


if(isset($_GET['registered']))
{
    $message = "Registration Successful! Please Login.";
}

if(isset($_POST['login']))
{

   
    $user = new User();

    $result = $user->login(
        $_POST['email'],
        $_POST['password']
    );

   
   if(is_array($result))
{
    $_SESSION['user']=$result;

    header("Location: dashboard.php");
    exit();
}
else
{
    $message="Invalid Email or Password!";
}
}

include("../includes/header.php");


?>
<?php
if(isset($_GET['reset']))
{
    echo '<div class="alert alert-success">
            Password Reset Successfully. Please Login.
          </div>';
}
?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3 class="text-center">

Login

</h3>

</div>

<div class="card-body">

<?php

if($message!="")
{
    echo "<div class='alert alert-danger'>$message</div>";
}

?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-success w-100">

Login

</button>

<div class="text-center mt-3">

    <a href="forgot_password.php" class="fw-bold">

        Forgot Password?

    </a>

</div>

<hr>

<div class="text-center">

    <p class="mb-2">

        Don't have an account?

    </p>

    <a href="register.php" class="btn btn-outline-primary w-100">

        Register Now

    </a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>