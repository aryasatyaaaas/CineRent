<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../config/database.php';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['rememberMe']);

    if (empty($email)) {
        $errors[] = 'Email is required.';
    }

    if (empty($password)) {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {

        try {

            $sql = "SELECT id, username, email, password, role
                    FROM Users
                    WHERE email = :email";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'email' => $email
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($rememberMe) {

                    setcookie('user_id', (string) $user['id'], [
                        'expires' => time() + (7 * 24 * 60 * 60),
                        'path' => '/',
                        'secure' => !empty($_SERVER['HTTPS']) &&
                            $_SERVER['HTTPS'] !== 'off',
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);

                } else {

                    setcookie('user_id', '', [
                        'expires' => time() - 3600,
                        'path' => '/',
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);

                }

                header("Location: ../film-catalog.php");
                exit;

            } else {

                $errors[] = 'Invalid email or password.';

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $errors[] = 'Something went wrong. Please try again.';

        }
    }
}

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

            <?php if (!empty($errors)): ?>

                <div class="error-message">

                    <?php foreach ($errors as $error): ?>

                        <p>
                            <?= htmlspecialchars($error) ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <form action="" method="POST" class="register-form">

                <div class="form-group">
                    <label for="email">Email</label>

                    <input type="email" name="email" id="email" placeholder="example@gmail.com"
                        value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input type="password" name="password" id="password" placeholder="Minimum 8 characters" required>
                </div>

                <div class="remember-me">
                    <input type="checkbox" name="rememberMe" id="rememberMe" value="1">

                    <label for="rememberMe">
                        Remember me for 7 days
                    </label>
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