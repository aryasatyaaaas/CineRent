<?php


require_once __DIR__ . '/config/database.php';


$sql = "SELECT
            Films.id,
            Films.title,
            Films.description,
            Genres.name AS genre
        FROM Films
        INNER JOIN Genres
            ON Films.genreId = Genres.id
        ORDER BY RAND()
        LIMIT 6";


$stmt = $pdo->query($sql);


$films = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineRent</title>


    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <main>


        <section class="hero-section">

            <h1 class="title">
                Welcome to <span>CineRent</span>
            </h1>

            <h2>
                Browse thousands of DVD & Blu-ray titles - rent, enjoy, return.
            </h2>

            <div class="button-section">

                <a href="film-catalog.php" class="browse">
                    Browse Catalog
                </a>

                <a href="guest/register.php" class="join">
                    Join Free
                </a>

            </div>

        </section>

        <hr>

        <section class="featured-section">

            <p>FEATURED TONIGHT</p>

            <h1>Randomly Picked For You</h1>


            <div class="film-grid">

                <?php if (empty($films)): ?>

                    <p>No films available yet.</p>

                <?php else: ?>

                    <?php foreach ($films as $film): ?>

                        <div class="film-card">

                            <h3>
                                <?= htmlspecialchars($film['title']) ?>
                            </h3>



                            <p>
                                <?= htmlspecialchars($film['description']) ?>
                            </p>



                            <p>
                                Genre:
                                <?= htmlspecialchars($film['genre']) ?>
                            </p>



                            <a href="film-detail.php?id=<?= (int) $film['id'] ?>">
                                View Detail
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>



    <?php require_once __DIR__ . '/includes/footer.php'; ?>


</body>

</html>