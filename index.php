<?php

require_once "config/Database.php";

$database = new Database();

$conn = $database->connect();

echo "<h2>Database Connected Successfully!</h2>";

?>
<?php

require_once "classes/User.php";

$user = new User();

echo "User Class Created Successfully!";

?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">

    <h1 class="text-center">CampusHub Pro</h1>

    <p class="text-center">Smart University Management System</p>

    <div class="text-center mt-4">

        <a href="views/register.php" class="btn btn-primary">Register</a>

        <a href="views/login.php" class="btn btn-success">Login</a>

    </div>

</div>

<?php include("includes/footer.php"); ?>