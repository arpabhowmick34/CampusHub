<?php require_once __DIR__ . "/functions.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo isset($pageTitle) ? e($pageTitle) . " - CampusHub" : "CampusHub"; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="<?php echo url('assets/css/style.css'); ?>" rel="stylesheet">

</head>

<body>

<?php if (isLoggedIn()) { ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <!-- Sidebar toggle, only visible on small screens -->
        <button class="btn btn-outline-light d-md-none me-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar">
            &#9776;
        </button>

        <a class="navbar-brand fw-bold" href="<?php echo url('views/dashboard.php'); ?>">
            CampusHub
        </a>

        <div class="ms-auto d-flex align-items-center">

            <span class="text-white me-3 d-none d-sm-inline">
                <?php echo e(currentUser()['name']); ?>
                <span class="badge bg-secondary">
                    <?php echo e(currentUser()['role']); ?>
                </span>
            </span>

            <a href="<?php echo url('views/profile.php'); ?>" class="btn btn-sm btn-outline-light me-2">
                Profile
            </a>

            <a href="<?php echo url('logout.php'); ?>" class="btn btn-sm btn-danger">
                Logout
            </a>

        </div>

    </div>

</nav>

<?php } ?>
