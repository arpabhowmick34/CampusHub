<?php

require_once "../classes/User.php";

$message = "";

if(isset($_POST['sendOtp']))
{
    $user = new User();

    $result = $user->sendOTP($_POST['email']);

  if($result=="success") {
    echo "Redirecting...";
    header("Refresh:2; url=verify_otp.php?email=".$_POST['email']);
    exit();
}
    elseif($result=="email_not_found") {
    $message="Email Not Found!";
   }

}

include("../includes/header.php");

?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3 class="text-center">

Forgot Password

</h3>

</div>

<div class="card-body">

<?php

if($message!="")
{
    echo "<div class='alert alert-info'>$message</div>";
}

?>

<form method="POST">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

<br>

<button
class="btn btn-warning w-100"
name="sendOtp">

Send OTP

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>