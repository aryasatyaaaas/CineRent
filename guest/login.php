<?php

require __DIR__ . '/../config/database.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineRent - Login</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    <main class="register-main">
        <div class="register-card">
            <div class="register-header">
                <h1>CineRent</h1>
                <h2>Sign In</h2>
                <p>Access your CineRent account</p>
            </div>
            <form action="" method="POST" class="register-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="example@gmail.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Minimum 8 characters" required>
                </div>
                <button type="submit" class="register-button">
                    Sign In
                </button>
            </form>
            <div class="register-footer">
                <p>
                    Don't have an account?
                    <a href="register.php">Register here</a>
                </p>
            </div>
        </div>
    </main>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>