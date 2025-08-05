<?php
include("../db.php"); // Include database connection

try {
    $stmt = $PDO->prepare("SELECT title, author, isbn, image, quantity FROM books");
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
 // You can loop through $books or process the data as needed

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

<style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        
    </style>

</head>
<body>

 <header class="header">
     <a href="">Admin Dashboard</a>

     <div class="logout">
         <a href="\library\admin\admin dashboard.php" class="btn btn-primary">Back</a>
     </div>
 </header>

<h2 style="text-align:center;" >Library Books</h2>

<table>
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Isbn</th>
        <th>Image</th>
        <th>Quantity</th>
    </tr>
    <?php foreach ($books as $book): ?>
    <tr>
        <td><?= htmlspecialchars($book['title']) ?></td>
        <td><?= htmlspecialchars($book['author']) ?></td>
        <td><?= htmlspecialchars($book['isbn']) ?></td>
        <td>
            <?php if (!empty($book['image'])): ?>
                <img src="<?= '../images/' . htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" width="100">
            <?php else: ?>
                <p>No image available</p>
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($book['quantity']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>


</body>
</html>
