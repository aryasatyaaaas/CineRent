<?php

require __DIR__ . '/../config/database.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinerent - Register</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="register-main">

        <form action="" method="post" class="register-form">
            <h1>CineRent</h1>
            <h2>Create Account</h2>
            <p>Join CineRent and start renting today!</p>
            <label for="username">Username</label>
            <input type="text" name="username" id="username">
            <label for="email">Email</label>
            <input type="email" name="email" id="email">
            <div>
                <label for="password">Password</label>
                <input type="password" name="password" id="password">
                <label for="gender">Gender</label>
                <select name="gender" id="">
                    <option value="">--</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div>
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" name="confirmPassword" id="confirmPassword">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob">
            </div>
            <button>Create Account</button>
            <p>Already have an account? <a href="login.php">Sign in</a></p>
        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>