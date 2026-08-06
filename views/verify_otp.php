<?php

require_once "../classes/User.php";

$message = "";

if(isset($_POST['verify']))
{
    $user = new User();

    $result = $user->verifyOTP(
        $_POST['email'],
        $_POST['otp']
    );

    if($result=="success")
    {
        header("Location: reset_password.php?email=".$_POST['email']);
        exit();
    }
    else
    {
        $message="Invalid or Expired OTP!";
    }
}

include("../includes/header.php");

?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-info">

<h3 class="text-center">

Verify OTP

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

<label>Email</label>
<input
type="email"
name="email"
class="form-control"
value="<?php echo isset($_GET['email']) ? $_GET['email'] : ''; ?>"
readonly>

<br>

<label>OTP</label>

<input
type="text"
name="otp"
class="form-control"
required>

<br>

<button
class="btn btn-info w-100"
name="verify">

Verify OTP

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>