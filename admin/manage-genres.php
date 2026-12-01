<?php

require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $errors[] = 'Genre name is required.';
    } elseif (mb_strlen($name) > 30) {
        $errors[] = 'Genre name must not exceed 30 characters.';
    }

    if (empty($errors)) {
        try {
            $checkGenre = $pdo->prepare(
                "SELECT id FROM Genres WHERE name = :name"
            );

            $checkGenre->execute([
                'name' => $name
            ]);

            if ($checkGenre->fetch()) {
                $errors[] = 'Genre name already exists.';
            }
            if (empty($errors)) {

                $sql = "INSERT INTO Genres (name)
                        VALUES (:name)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'name' => $name
                ]);

                header("Location: manage-genres.php");
                exit;
            }

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = 'Genre name already exists.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Failed to add genre.';
            }

        }
    }
}

$sql = "SELECT
            Genres.id,
            Genres.name,
            COUNT(Films.id) AS film_count
        FROM Genres
        LEFT JOIN Films
            ON Genres.id = Films.genreId
        GROUP BY Genres.id, Genres.name
        ORDER BY Genres.id ASC";

$stmt = $pdo->query($sql);
$genres = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <p class="backToDashboard">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>
        <hr>
        <form action="" method="POST" class="add-genre-form">
            <h3>Add Genre</h3>
            <p>Create a new genre category</p>
            <label for="name">Genre Name *</label>
            <input type="text" name="name" id="name" placeholder="Max 30 characters" maxlength="30"
                value="<?= htmlspecialchars($name) ?>" required>
            <button type="submit">Add Genre</button>
            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p>
                            <?= htmlspecialchars($error) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </form>
        <section class="genre-list">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Genre Name</th>
                        <th>Film Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($genres)): ?>
                        <tr>
                            <td colspan="4">No genres available.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($genres as $genre): ?>
                            <tr>
                                <td>
                                    <?= (int) $genre['id'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($genre['name']) ?>
                                </td>
                                <td>
                                    <?= (int) $genre['film_count'] ?> Films
                                </td>
                                <td>
                                    <button class="editGenreBtn">Edit</button>
                                    <button class="deleteGenreBtn">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>

</html>