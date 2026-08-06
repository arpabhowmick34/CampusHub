<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include("../includes/header.php");

?>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-3 bg-dark text-white vh-100">

<h2 class="mt-4 text-center">

CampusHub

</h2>

<hr>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
🏠 Dashboard
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
🚌 Bus Information
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
📢 Notices
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
📚 Study Materials
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
🎒 Lost & Found
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
👥 Clubs
</a>

<a href="#" class="btn btn-dark w-100 text-start mb-2">
👤 Profile
</a>

<a href="../logout.php" class="btn btn-danger w-100 mt-4">

Logout

</a>

</div>

<!-- Main Content -->

<div class="col-md-9">

<h1 class="mt-4">

Welcome,

<?php echo $_SESSION['user']['name']; ?>

</h1>

<hr>

<div class="row">

<div class="col-md-4">

<div class="card text-center shadow">

<div class="card-body">

<h3>12</h3>

<p>Total Notices</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card text-center shadow">

<div class="card-body">

<h3>55</h3>

<p>Study Materials</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card text-center shadow">

<div class="card-body">

<h3>8</h3>

<p>Bus Routes</p>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>