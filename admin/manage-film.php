<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin-auth.php'


    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineRent - Manage Film</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main>
        <div class="menubar">
            <h1>Manage Films</h1>
            <button>+Add New Film</button>
        </div>
        <p class="backToDashboard"><a href="dashboard.php">Back to Dashboard</a></p>


        <form action="
        ">
            <input type="text" name="" id="searchMovie" placeholder="Search by title or director">

        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>