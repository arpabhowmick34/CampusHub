<?php

require_once "../classes/User.php";

$message = "";

$user = new User();

if(isset($_POST['register']))
{
    $result = $user->register(
        $_POST['name'],
        $_POST['student_id'],
        $_POST['department'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['password']
    );

    if($result===true)
{
    header("Location: login.php?registered=1");
    exit();
}
    elseif($result == "email_exists")
    {
        $message = "Email already exists!";
    }
    elseif($result == "student_exists")
    {
    $message = "Student ID already exists!";
    }
    elseif($result == "password_length")
    {
        $message = "Password must be at least 8 characters.";
    }
    elseif($result == "password_upper")
    {
        $message = "Password must contain at least one uppercase letter.";
    }
    elseif($result == "password_lower")
    {
        $message = "Password must contain at least one lowercase letter.";
    }
    elseif($result == "password_number")
    {
        $message = "Password must contain at least one number.";
    }
    else
    {
        $message = "Registration Failed!";
    }
}

include("../includes/header.php");

?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h3 class="text-center">
                        Student Registration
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

                        <div class="mb-3">

                            <label>Full Name</label>

                            <input type="text" name="name" class="form-control" required>

                        </div>

                        <div class="mb-3">

                            <label>Student ID</label>

                            <input type="text" name="student_id" class="form-control" required>

                        </div>

                        <div class="mb-3">

                            <label>Department</label>

                            <input
                                type="text"
                                name="department"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label>Phone</label>

                            <input
                                type="text"
                                name="phone"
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
                            name="register"
                            class="btn btn-primary w-100">

                            Register

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>