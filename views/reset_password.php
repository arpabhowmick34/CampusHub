<?php

require_once "../classes/User.php";

$message = "";

$email = "";

if(isset($_GET['email']))
{
    $email = $_GET['email'];
}

if(isset($_POST['reset']))
{
    $user = new User();

    $result = $user->resetPassword(
        $_POST['email'],
        $_POST['password']
    );

   if($result=="success")
   {
    header("Location: login.php?reset=success");
    exit();
    }
    else
    {
        $message="Failed!";
    }
}

include("../includes/header.php");

?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-success">

<h3 class="text-center">

Reset Password

</h3>

</div>

<div class="card-body">

<?php

if($message!="")
{
    echo "<div class='alert alert-success'>$message</div>";
}

?>

<form method="POST">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $email; ?>"
readonly>

<br>

<label>New Password</label>

<input
type="password"
name="password"
class="form-control"
required>

<br>

<button
class="btn btn-success w-100"
name="reset">

Reset Password

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>