<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin-auth.php'

    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main>
        <h1 class="title">Welcome back, <span><?php echo $_SESSION['username']; ?></span>!</h1>
        <h2>Here all the overview of CineRent system.</h2>
    </main>
</body>

</html>