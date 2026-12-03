<?php

require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {

        $filmId = filter_var(
            $_POST['film_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$filmId || $filmId < 1) {

            $errors[] = 'Invalid film ID.';

        } else {

            try {

                $checkRental = $pdo->prepare(
                    "SELECT COUNT(*) FROM RentalDetails
                     WHERE filmId = :filmId"
                );

                $checkRental->execute([
                    'filmId' => $filmId
                ]);

                $rentalCount = $checkRental->fetchColumn();

                $checkCart = $pdo->prepare(
                    "SELECT COUNT(*) FROM CartItems
                     WHERE filmId = :filmId"
                );

                $checkCart->execute([
                    'filmId' => $filmId
                ]);

                $cartCount = $checkCart->fetchColumn();

                if ($rentalCount > 0 || $cartCount > 0) {

                    $errors[] = 'This film cannot be deleted because it is used in a cart or rental transaction.';

                } else {

                    $stmt = $pdo->prepare(
                        "DELETE FROM Films WHERE id = :id"
                    );

                    $stmt->execute([
                        'id' => $filmId
                    ]);

                    if ($stmt->rowCount() > 0) {
                        header("Location: manage-films.php");
                        exit;
                    }

                    $errors[] = 'Film not found.';

                }

            } catch (PDOException $e) {

                error_log($e->getMessage());
                $errors[] = 'Failed to delete film.';

            }
        }
    }
}

$search = trim($_GET['search'] ?? '');
$genreFilter = $_GET['genre'] ?? '';

$sqlGenres = "SELECT id, name FROM Genres ORDER BY name ASC";
$stmtGenres = $pdo->query($sqlGenres);
$genres = $stmtGenres->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT
            Films.id,
            Films.title,
            Films.director,
            Films.releaseYear,
            Films.stock,
            Films.imageURL,
            Genres.name AS genre
        FROM Films
        INNER JOIN Genres
            ON Films.genreId = Genres.id
        WHERE 1=1";

$params = [];

if ($search !== '') {

    $sql .= " AND (
                Films.title LIKE :titleSearch
                OR Films.director LIKE :directorSearch
              )";

    $params['titleSearch'] = '%' . $search . '%';
    $params['directorSearch'] = '%' . $search . '%';
}

if ($genreFilter !== '') {

    $selectedGenre = filter_var(
        $genreFilter,
        FILTER_VALIDATE_INT
    );

    if ($selectedGenre !== false && $selectedGenre > 0) {

        $sql .= " AND Films.genreId = :genreId";

        $params['genreId'] = $selectedGenre;

    }
}

$sql .= " ORDER BY Films.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$films = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineRent - Manage Films</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="manage-films-container">

        <div class="menubar">

            <h1>Manage Films</h1>

            <a href="add-film.php" class="add-film-btn">
                + Add New Film
            </a>

        </div>

        <p class="backToDashboard">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>

        <hr>

        <?php if (!empty($errors)): ?>

            <div class="error-message">

                <?php foreach ($errors as $error): ?>

                    <p>
                        <?= htmlspecialchars($error) ?>
                    </p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <form action="" method="GET" class="film-filter-form">

            <input type="text" name="search" placeholder="Search by title or director"
                value="<?= htmlspecialchars($search) ?>">

            <select name="genre">

                <option value="">All Genres</option>

                <?php foreach ($genres as $genre): ?>

                    <option value="<?= (int) $genre['id'] ?>" <?= (string) $genreFilter === (string) $genre['id'] ? 'selected' : '' ?>
                        >
                        <?= htmlspecialchars($genre['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="search-btn">
                Search
            </button>

            <a href="manage-films.php" class="reset-btn">
                Reset
            </a>

        </form>


        <section class="film-list">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Director</th>
                        <th>Year</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($films)): ?>

                        <tr>
                            <td colspan="8">
                                No films available.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($films as $film): ?>

                            <tr>

                                <td>
                                    <?= (int) $film['id'] ?>
                                </td>

                                <td>

                                    <?php if (!empty($film['imageURL'])): ?>

                                        <img src="<?= htmlspecialchars($film['imageURL']) ?>"
                                            alt="<?= htmlspecialchars($film['title']) ?>" class="film-thumbnail" loading="lazy">

                                    <?php else: ?>

                                        <div class="no-poster">
                                            No Image
                                        </div>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars($film['title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($film['genre']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($film['director']) ?>
                                </td>

                                <td>
                                    <?= (int) $film['releaseYear'] ?>
                                </td>

                                <td>
                                    <?= (int) $film['stock'] ?>
                                </td>

                                <td class="film-actions">

                                    <a href="edit-film.php?id=<?= (int) $film['id'] ?>" class="edit-film-btn">
                                        Edit
                                    </a>

                                    <form action="" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this film?')">

                                        <input type="hidden" name="action" value="delete">

                                        <input type="hidden" name="film_id" value="<?= (int) $film['id'] ?>">

                                        <button type="submit" class="delete-film-btn">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>