
<?php

require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];

$title = '';
$description = '';
$director = '';
$releaseYear = '';
$stock = '';
$genreId = '';
$imageURL = '';

$stmt = $pdo->query(
    "SELECT id, name FROM Genres ORDER BY name ASC"
);

$genres = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $director = trim($_POST['director'] ?? '');
    $releaseYear = trim($_POST['releaseYear'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $genreId = $_POST['genreId'] ?? '';
    $imageURL = trim($_POST['imageURL'] ?? '');

    if (empty($title)) {
        $errors[] = 'Film title is required.';
    } elseif (mb_strlen($title) < 3 || mb_strlen($title) > 50) {
        $errors[] = 'Film title must be between 3 and 50 characters.';
    }

    if (empty($description)) {
        $errors[] = 'Description is required.';
    } elseif (mb_strlen($description) > 300) {
        $errors[] = 'Description cannot exceed 300 characters.';
    }

    if (empty($director)) {
        $errors[] = 'Director is required.';
    } elseif (mb_strlen($director) > 50) {
        $errors[] = 'Director cannot exceed 50 characters.';
    }

    if ($releaseYear === '') {
        $errors[] = 'Release year is required.';
    } elseif (
        !ctype_digit($releaseYear) ||
        (int) $releaseYear < 1 ||
        (int) $releaseYear > (int) date('Y')
    ) {
        $errors[] = 'Release year must be a valid year and cannot exceed the current year.';
    }

    if ($stock === '') {
        $errors[] = 'Stock is required.';
    } elseif (!ctype_digit($stock)) {
        $errors[] = 'Stock must be a non-negative number.';
    }

    $selectedGenre = filter_var(
        $genreId,
        FILTER_VALIDATE_INT
    );

    if (!$selectedGenre || $selectedGenre < 1) {

        $errors[] = 'Please select a genre.';

    } else {

        $checkGenre = $pdo->prepare(
            "SELECT id FROM Genres WHERE id = :id"
        );

        $checkGenre->execute([
            'id' => $selectedGenre
        ]);

        if (!$checkGenre->fetch()) {
            $errors[] = 'Selected genre does not exist.';
        }
    }

    if ($imageURL !== '') {

        $imagePath = parse_url($imageURL, PHP_URL_PATH);
        $extension = strtolower(
            pathinfo($imagePath ?? '', PATHINFO_EXTENSION)
        );

        if (
            mb_strlen($imageURL) > 255 ||
            !filter_var($imageURL, FILTER_VALIDATE_URL) ||
            !in_array($extension, ['jpg', 'png'], true)
        ) {
            $errors[] = 'Image URL must be a valid JPG or PNG link with a maximum of 255 characters.';
        }
    }

    if (empty($errors)) {

        try {

            $sql = "INSERT INTO Films
                    (genreId, title, description, director, releaseYear, stock, imageURL)
                    VALUES
                    (:genreId, :title, :description, :director, :releaseYear, :stock, :imageURL)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'genreId' => $selectedGenre,
                'title' => $title,
                'description' => $description,
                'director' => $director,
                'releaseYear' => (int) $releaseYear,
                'stock' => (int) $stock,
                'imageURL' => $imageURL !== '' ? $imageURL : null
            ]);

            header("Location: manage-films.php");
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $errors[] = 'Failed to add film. Please try again.';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineRent - Add Film</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="add-film-container">

        <div class="page-header">
            <h1>Add New Film</h1>

            <a href="manage-films.php">
                Back to Manage Films
            </a>
        </div>

        <hr>

        <form action="" method="POST" class="add-film-form">

            <?php if (!empty($errors)): ?>

                <div class="error-message">

                    <?php foreach ($errors as $error): ?>

                        <p><?= htmlspecialchars($error) ?></p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="form-group">
                <label for="title">Film Title *</label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    placeholder="3–50 characters"
                    minlength="3"
                    maxlength="50"
                    value="<?= htmlspecialchars($title) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Description *</label>

                <textarea
                    name="description"
                    id="description"
                    placeholder="Film synopsis..."
                    maxlength="300"
                    required
                ><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="director">Director *</label>

                    <input
                        type="text"
                        name="director"
                        id="director"
                        placeholder="Maximum 50 characters"
                        maxlength="50"
                        value="<?= htmlspecialchars($director) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="releaseYear">Release Year *</label>

                    <input
                        type="number"
                        name="releaseYear"
                        id="releaseYear"
                        placeholder="e.g. 2010"
                        min="1"
                        max="<?= date('Y') ?>"
                        value="<?= htmlspecialchars($releaseYear) ?>"
                        required
                    >
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="stock">Stock *</label>

                    <input
                        type="number"
                        name="stock"
                        id="stock"
                        placeholder="0"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($stock) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="genreId">Genre *</label>

                    <select
                        name="genreId"
                        id="genreId"
                        required
                        <?= empty($genres) ? 'disabled' : '' ?>
                    >

                        <option value="">-- Select Genre --</option>

                        <?php foreach ($genres as $genre): ?>

                            <option
                                value="<?= (int) $genre['id'] ?>"
                                <?= (string) $genreId === (string) $genre['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($genre['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if (empty($genres)): ?>

                        <p class="field-note">
                            No genres available.
                            <a href="manage-genres.php">Add Genre first</a>.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

            <div class="form-group">
                <label for="imageURL">Poster Image URL</label>

                <input
                    type="url"
                    name="imageURL"
                    id="imageURL"
                    placeholder="https://example.com/poster.jpg"
                    maxlength="255"
                    value="<?= htmlspecialchars($imageURL) ?>"
                >

                <p class="field-note">
                    Accepted formats: JPG and PNG.
                </p>
            </div>

            <div class="form-actions">

                <button
                    type="submit"
                    class="add-film-submit"
                    <?= empty($genres) ? 'disabled' : '' ?>
                >
                    Add Film
                </button>

                <a href="manage-films.php" class="cancel-film-btn">
                    Cancel
                </a>

            </div>

        </form>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
