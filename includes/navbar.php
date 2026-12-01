<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$documentRoot = rtrim(
    str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])),
    '/'
);

$baseUrl = '';

if (
    $projectRoot &&
    $documentRoot &&
    stripos($projectRoot, $documentRoot . '/') === 0
) {
    $baseUrl = substr($projectRoot, strlen($documentRoot));
}

$role = $_SESSION['role'] ?? 'Guest';
$username = $_SESSION['username'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

?>

<nav class="navbar">

    <div class="nav-links">

        <a href="<?= $baseUrl ?>/index.php" class="logo">
            CineRent
        </a>

        <a href="<?= $baseUrl ?>/index.php">Home</a>

        <a href="<?= $baseUrl ?>/film-catalog.php">Film Catalog</a>

        <?php if ($role === 'Member'): ?>

            <a href="<?= $baseUrl ?>/member/cart.php">Cart</a>

            <a href="<?= $baseUrl ?>/member/rentals.php">
                My Rentals
            </a>

        <?php elseif ($role === 'Admin'): ?>

            <a href="<?= $baseUrl ?>/admin/dashboard.php">
                Dashboard
            </a>

        <?php endif; ?>

    </div>

    <div class="nav-account">

        <?php if ($role === 'Guest'): ?>

            <a href="<?= $baseUrl ?>/guest/login.php" class="login-btn">
                Login
            </a>

            <a href="<?= $baseUrl ?>/guest/register.php" class="register-btn">
                Register
            </a>

        <?php else: ?>

            <a href="<?= $baseUrl ?>/<?= $role === 'Admin' ? 'admin' : 'member' ?>/profile.php">🙍‍♂️
                <?= htmlspecialchars($username) ?>
            </a>

            <span class="role-badge">
                <?= htmlspecialchars($role) ?>
            </span>

            <a href="<?= $baseUrl ?>/guest/logout.php" class="login-btn">
                Logout
            </a>

        <?php endif; ?>

    </div>

</nav>