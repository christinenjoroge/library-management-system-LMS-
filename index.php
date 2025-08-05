
<?php
include "db.php";

try {
    $stmt = $PDO->prepare("SELECT title, author, isbn, image, quantity FROM books");
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching books: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <style>
        /* Ensure the hero section is full screen */
        .hero-section {
            background: url('image/image.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        /* Fix the books section position */
        .books-section {
            background: white;
            padding: 60px 0;
            margin-top: 50px; /* Forces space below */
        }

/* Ensure the books cards have the same height */
.card {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.card-body {
    flex-grow: 1; /* Ensures the body section grows and fills space */
}
       /* Ensure HTML and body allow scrolling */
        html, body {
            overflow-y: auto !important;
        }

        
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container">
            <a href="#" class="navbar-brand">Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="admin_login.php" class="nav-link">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center text-white d-flex align-items-center">
        <div class="container ">
            <h1>Welcome to Your Digital Library</h1>
            <p class="lead text-white">A smarter way to organize, access, and manage your library resources.</p>
            <a href="register.php" class="btn btn-primary btn-lg">Register</a>
        </div>
    </section>

    <!-- Books Display Section -->
<form action="search_results.php" method="GET">
  <div class="container pt-5">
  <div class="row">
    <div class="col-sm-4 col-lg-6"> <!-- Adjust this value to change the width -->
      <input class="form-control me-1" type="search" placeholder="Search" aria-label="Search">
    </div>
    <div class="col-auto ">
      <button class="btn btn-primary btn-lg " type="submit">Search</button>
    </div>
  </div>
</div>
</form>



    <section class="books-section">
        <div class="container">
            <div class="row">
                <!-- Loop through books and display each one -->
                <?php foreach ($books as $book): ?>
                    <div class="col-sm-4 col-lg-6 pt-4">
                        <div class="card">
                            <!-- Check if image exists -->
                            <?php if (!empty($book['image'])): ?>
                                <img src="images/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="card-img-top img-fluid" />
                            <?php else: ?>
                                <p class="card-img-top text-center">No image available</p>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h2 class="card-title"><?= htmlspecialchars($book['title']) ?></h2>
                                <h3 class="card-subtitle text-muted"><?= htmlspecialchars($book['author']) ?></h3>
                                <p class="card-text">ISBN: <?= htmlspecialchars($book['isbn']) ?></p>
                                <p class="card-text">Quantity: <?= htmlspecialchars($book['quantity']) ?></p>
                                <a href="borrow.php"  class="btn btn-primary btn-lg">Borrow</a>


                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>









    <!-- Footer -->
    <footer class="bg-dark py-3">
        <p class="text-center text-white mb-0">Copyright &copy; Christine Njoroge</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


