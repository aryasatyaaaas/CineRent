<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? 'Guest';

?>

<nav class="navbar">



    <div class="nav-links">
        <h1 class="logo">
            CineRent
        </h1>
        <a href="../index.php">Home</a>
        <a href="../films.php">Film Catalog</a>
    </div>

    <div class="nav-account">

        <?php if ($role === 'Guest'): ?>

            <a href="CineRent/guest/login.php" class="login-btn">Login</a>

            <a href="guest/register.php" class="register-btn">
                Register
            </a>

        <?php endif; ?>

    </div>

</nav>