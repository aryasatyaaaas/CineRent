<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin-auth.php'

    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinerent - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main>
        <h1 class="title">Welcome back, <span><?php echo $_SESSION['username']; ?></span>!</h1>
        <h2>Here all the overview of CineRent system.</h2>
        <div>
            <h3>MANAGEMENT</h3>
            <h1>Quick Access</h1>
            <div class="menu-container">
                <div href="" class="manage-menu-button"><a href="manage-film.php">Manage Film</a></div>
                <div href="" class="manage-menu-button"><a href="manage-genres.php">Manage Genres</a></div>
                <div href="" class="manage-menu-button"><a href="manage-users.php">Manage Users</a></div>
                <div href="" class="manage-menu-button"><a href="manage-rentals.php">Manage Rentals</a></div>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>