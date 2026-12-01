<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin-auth.php'


    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineRent - Manage Genres</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
    <main>
        <h1>Manage Genres</h1>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
        <hr>
        <form action="" method="post" class="add-genre-form">
            <h3>Add Genre</h3>
            <p>Create a new genre category</p>
            <label for="">Genre name*</label>
            <input type="text" name="" id="searchMovie" placeholder="Max 30 char">
            <button>Add Genre</button>
        </form>

    </main>
</body>

</html>