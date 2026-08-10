<?php

require_once "../includes/admin_check.php";
require_once "../classes/User.php";

$user = new User();

$message = "";


// change someone's role
if (isset($_POST['changeRole'])) {

    $id   = (int) $_POST['user_id'];
    $role = $_POST['role'];

    // an admin must not change their own role, or nobody can get in
    if ($id == currentUserId()) {

        setMessage("You cannot change your own role.", "danger");

    } elseif ($user->setRole($id, $role)) {

        setMessage("Role updated.", "success");

    } else {
        setMessage("Could not update the role.", "danger");
    }

    redirect(url("admin/users.php"));
}


// delete a user
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    if ($id == currentUserId()) {

        setMessage("You cannot delete your own account.", "danger");

    } else {

        $result = $user->deleteUser($id);

        if ($result == "success") {
            setMessage("User deleted.", "success");
        } elseif ($result == "has_data") {
            setMessage("This user has notices, complaints or clubs attached, so they cannot be deleted.", "warning");
        } else {
            setMessage("Could not delete the user.", "danger");
        }
    }

    redirect(url("admin/users.php"));
}


$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$role   = isset($_GET['role'])   ? $_GET['role']         : "";

$result = $user->getAllUsers($search, $role);

$pageTitle = "Manage Users";

include("../includes/page_start.php");

?>

<h1 class="mb-4">Manage Users</h1>

<?php showMessage(); ?>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-primary"><?php echo e($user->countByRole('student')); ?></h3>
                <p>Students</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-info"><?php echo e($user->countByRole('club_leader')); ?></h3>
                <p>Club Leaders</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card text-center shadow-sm">
            <div class="card-body">
                <h3 class="text-dark"><?php echo e($user->countByRole('admin')); ?></h3>
                <p>Admins</p>
            </div>
        </div>
    </div>

</div>

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-5">
        <input type="text" name="search" class="form-control"
               placeholder="Search name, email or student ID..."
               value="<?php echo e($search); ?>">
    </div>

    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">All roles</option>
            <option value="student"     <?php if ($role == "student")     echo "selected"; ?>>Students</option>
            <option value="club_leader" <?php if ($role == "club_leader") echo "selected"; ?>>Club Leaders</option>
            <option value="admin"       <?php if ($role == "admin")       echo "selected"; ?>>Admins</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<div class="card shadow-sm">

<div class="table-responsive">

<table class="table table-hover mb-0 align-middle">

    <thead class="table-light">
        <tr>
            <th>Name</th>
            <th>Student ID</th>
            <th>Department</th>
            <th>Email</th>
            <th style="width:230px;">Role</th>
            <th style="width:90px;">Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result->num_rows == 0) { ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td>
                <?php echo e($row['name']); ?>

                <?php if ($row['id'] == currentUserId()) { ?>
                    <span class="badge bg-secondary">You</span>
                <?php } ?>
            </td>

            <td><?php echo e($row['student_id']); ?></td>

            <td><?php echo e($row['department']); ?></td>

            <td class="text-muted small"><?php echo e($row['email']); ?></td>

            <td>

                <?php if ($row['id'] == currentUserId()) { ?>

                    <!-- cannot change your own role, so just show it -->
                    <span class="badge bg-dark"><?php echo e($row['role']); ?></span>

                <?php } else { ?>

                    <form method="POST" class="d-flex gap-1">

                        <input type="hidden" name="user_id" value="<?php echo e($row['id']); ?>">

                        <select name="role" class="form-select form-select-sm">
                            <option value="student"     <?php if ($row['role'] == "student")     echo "selected"; ?>>Student</option>
                            <option value="club_leader" <?php if ($row['role'] == "club_leader") echo "selected"; ?>>Club Leader</option>
                            <option value="admin"       <?php if ($row['role'] == "admin")       echo "selected"; ?>>Admin</option>
                        </select>

                        <button type="submit" name="changeRole" class="btn btn-sm btn-outline-primary">
                            Save
                        </button>

                    </form>

                <?php } ?>

            </td>

            <td>

                <?php if ($row['id'] != currentUserId()) { ?>

                    <a href="?delete=<?php echo e($row['id']); ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this user? This cannot be undone.');">Delete</a>

                <?php } ?>

            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>

</div>

</div>

<?php include("../includes/page_end.php"); ?>
