<?php
include("../db.php"); // Include database connection

try {
    // Query to fetch the number of books available (quantity field from books table)
    $stmt = $PDO->prepare("SELECT title, author, isbn, image, quantity FROM books");
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate total available books
    $availableBooks = 0;
    foreach ($books as $book) {
        $availableBooks += $book['quantity']; // Assuming 'quantity' is the available stock
    }

    // Query to get the total number of borrowed books (assuming there's a borrowed_books table)
    // $stmt = $PDO->prepare("SELECT COUNT(*) AS borrowed_books FROM borrowed_books");
    // $stmt->execute();
    // $borrowedResult = $stmt->fetch(PDO::FETCH_ASSOC);
    // $borrowedBooks = $borrowedResult['borrowed_books']; // Get count of borrowed books

    // Query to get the total number of returned books (assuming there's a returned_books table)
    // $stmt = $PDO->prepare("SELECT COUNT(*) AS returned_books FROM returned_books");
    // $stmt->execute();
    // $returnedResult = $stmt->fetch(PDO::FETCH_ASSOC);
    // $returnedBooks = $returnedResult['returned_books']; // Get count of returned books

} catch (PDOException $e) {
    die("Error fetching books: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<link rel="stylesheet" href="admin.css">


</head>
<body>

 <header class="header">
     <a href="">Admin Dashboard</a>

     <div class="logout">
         <a href="admin_logout.php" class="btn btn-primary">Logout</a>
     </div>
 </header>

 <aside>

     
     <ul>

        <li>
         <a href="Addbook.php">Addbook</a>
         </li>

          <li>
         <a href="manage user.php">manage user</a>
         </li>

          <li>
         <a href="view books.php">view book</a>
         </li>
     </ul>

 </aside>

 <div class="content">
     <h1>Welcome</h1>

 <div class="container-lg my-5 d-flex " >
    <div class="row">
        <!-- Available Books -->
        <div class="col-sm-4 col-lg-6 mb-4">
            <div class="p-5 bg-primary text-white text-center">
                <h4>Available Books</h4>
                <p><?php echo $availableBooks; ?></p>
            </div>
        </div>

        <!-- Number of Users -->
        <div class="col-sm-4 col-lg-6 mb-4">
            <div class="p-5 bg-primary text-white text-center">
                <h4>Number of Users</h4>
                <p>350</p>
            </div>
        </div>

        <!-- Borrowed Books -->
        <div class="col-sm-4 col-lg-6 mb-4">
            <div class="p-5 bg-primary text-white text-center">
                <h4>Borrowed Books</h4>
                <p>75</p>
            </div>
        </div>

        <!-- Returned Books -->
        <div class="col-sm-4 col-lg-6 mb-4">
            <div class="p-5 bg-primary text-white text-center">
                <h4>Returned Books</h4>
                <p>65</p>
            </div>
        </div>
    </div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>