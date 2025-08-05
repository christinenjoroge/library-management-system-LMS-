<?php

// Include your database connection file
include "db.php";

// Check if the query parameter is set
if (isset($_GET['query'])) {
    $query = htmlspecialchars($_GET['query']);  // Get the search term and sanitize it

    // Search the database for books that match the query in the title
    $stmt = $PDO->prepare("SELECT title, author FROM books WHERE TRIM(title) ILIKE :query");
    $stmt->execute(['query' => "%" . $query . "%"]);
    $books = $stmt->fetchAll();
} else {
    // If no query is provided, show a message
    $books = [];
    $query = '';
}

// Display the books (you can adjust the display as needed)
if (!empty($books)) {
    foreach ($books as $book) {
        echo "<p>" . htmlspecialchars($book['title']) . "</p>";
    }
} 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container pt-5">
        <h1>Search Results for: <?= htmlspecialchars($query) ?></h1>

        <div class="row">
            <?php if (count($books) > 0): ?>
                <?php foreach ($books as $book): ?>
                    <div class="col-md-4">
                        <div class="card">
                            <?php if (!empty($book['image'])): ?>
                                <img src="images/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="card-img-top" />
                            <?php else: ?>
                                <p class="card-img-top text-center">No image available</p>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h2 class="card-title"><?= htmlspecialchars($book['title']) ?></h2>
                                <h3 class="card-subtitle text-muted"><?= htmlspecialchars($book['author']) ?></h3>
                                <p class="card-text">ISBN: <?= htmlspecialchars($book['isbn']) ?></p>
                                <p class="card-text">Quantity: <?= htmlspecialchars($book['quantity']) ?></p>
                                <a href="borrow.php?book_id=<?= htmlspecialchars($book['id']) ?>" class="btn btn-primary">Borrow book</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No books found for your search.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
