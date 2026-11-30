<?php
    try {
        $db = new PDO(
            "mysql:host=localhost;dbname=cis239_movies;charset=utf8mb4",
            "root",
            ""
        );
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        exit("Database connection failed.");
    }

    $genre = trim($_GET['genre'] ?? '');
    $year = filter_input(
        INPUT_GET,
        'year',
        FILTER_VALIDATE_INT
    );

    $movies = [];

    if ($genre !== '' && $year !== false && $year !== null) {

        // ==========================================
        // YOUR CODE HERE
        //
        // Select movies matching BOTH:
        //   $genre
        //   $year
        //
        // Use a PDO prepared statement
        // with TWO parameters.
        //
        // Store the PDOStatement in $stmt.
        // ==========================================

        $query = 'SELECT m.title, m.release_year
                    FROM movies AS m
                    WHERE m.genre = :genre AND m.release_year = :year';
        $stmt = $db->prepare($query);
        $stmt->execute([':genre' => $genre,':year'=> $year]);
        $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>Movie Finder</title>
</head>
<body>

    <h1>Movie Finder</h1>

    <form method="get" action="index.php">
        <label for="genre">Genre:</label>
        <select name="genre" id="genre" required>
            <option value="Animation">Animation</option>
            <option value="Comedy">Comedy</option>
            <option value="Romance">Romance</option>
            <option value="Adventure">Adventure</option>
        </select>

        <label for="year">Release Year:</label>
        <select name="year" id="year" required>
            <option value="2001">2001</option>
            <option value="2003">2003</option>
            <option value="2004">2004</option>
        </select>

        <button type="submit">Find Movies</button>
    </form>

    <?php if (isset($_GET['genre'], $_GET['year'])): ?>

        <h2>Search Results</h2>

        <?php if ($movies): ?>
            <ul>
                <?php foreach ($movies as $movie): ?>
                    <li>
                        <?= htmlspecialchars($movie['title']) ?>
                        (<?= htmlspecialchars((string)$movie['release_year']) ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No movies found.</p>
        <?php endif; ?>

    <?php endif; ?>

</body>
</html>