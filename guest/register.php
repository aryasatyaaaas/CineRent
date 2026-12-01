<?php

require __DIR__ . '/../config/database.php';

$errors = [];

$username = '';
$email = '';
$gender = '';
$dob = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';

    if (empty($username)) {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) < 4 || strlen($username) > 20) {
        $errors[] = 'Username must be between 4 and 20 characters.';
    }

    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !str_ends_with($email, '@gmail.com')
    ) {
        $errors[] = 'Please enter a valid Gmail address.';
    }

    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!in_array($gender, ['Male', 'Female'], true)) {
        $errors[] = 'Please select a valid gender.';
    }

    $birthDate = DateTime::createFromFormat('!Y-m-d', $dob);
    $dateErrors = DateTime::getLastErrors();

    if (
        !$birthDate ||
        $birthDate->format('Y-m-d') !== $dob ||
        ($dateErrors !== false &&
            ($dateErrors['warning_count'] > 0 ||
                $dateErrors['error_count'] > 0)) ||
        ($birthDate && $birthDate >= new DateTime('today'))
    ) {
        $errors[] = 'Date of birth must be a valid date in the past.';
    }

    if (empty($errors)) {

        try {

            $checkUsername = $pdo->prepare(
                "SELECT id FROM Users WHERE username = :username"
            );

            $checkUsername->execute([
                'username' => $username
            ]);

            if ($checkUsername->fetch()) {
                $errors[] = 'Username is already taken.';
            }

            $checkEmail = $pdo->prepare(
                "SELECT id FROM Users WHERE email = :email"
            );

            $checkEmail->execute([
                'email' => $email
            ]);

            if ($checkEmail->fetch()) {
                $errors[] = 'Email is already registered.';
            }

            if (empty($errors)) {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO Users
                        (username, email, password, gender, dateOfBirth, role)
                        VALUES
                        (:username, :email, :password, :gender, :dob, :role)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'password' => $hashedPassword,
                    'gender' => $gender,
                    'dob' => $dob,
                    'role' => 'Member'
                ]);

                header("Location: ../film-catalog.php");
                exit;
            }

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = 'Username or email is already registered.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineRent - Register</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="register-main">

        <div class="register-card">

            <div class="register-header">
                <h1>CineRent</h1>
                <h2>Create Account</h2>
                <p>Join CineRent and start renting today!</p>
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
                    <label for="username">Username</label>

                    <input type="text" name="username" id="username" placeholder="4–20 characters" minlength="4"
                        maxlength="20" value="<?= htmlspecialchars($username) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input type="email" name="email" id="email" placeholder="example@gmail.com"
                        value="<?= htmlspecialchars($email) ?>" required>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input type="password" name="password" id="password" placeholder="Minimum 8 characters"
                            minlength="8" required>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>

                        <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Repeat password"
                            required>
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="gender">Gender</label>

                        <select name="gender" id="gender" required>

                            <option value="">-- Select Gender --</option>

                            <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>
                                Male
                            </option>

                            <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>
                                Female
                            </option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth</label>

                        <input type="date" name="dob" id="dob" value="<?= htmlspecialchars($dob) ?>"
                            max="<?= date('Y-m-d', strtotime('-1 day')) ?>" required>
                    </div>

                </div>

                <button type="submit" class="register-button">
                    Create Account
                </button>

            </form>

            <div class="register-footer">
                <p>
                    Already have an account?
                    <a href="login.php">Sign In</a>
                </p>
            </div>

        </div>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>