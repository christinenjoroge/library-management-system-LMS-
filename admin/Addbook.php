<?php
include("../db.php");


session_start();

// Make sure your form method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get data from the POST request
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $quantity = $_POST['quantity'];

    // Handle the image upload
    if(!isset($_FILES['image']) || $_FILES['image'] ['error']!=0){

    	die("Error uploading image.Error code:".$_FILES['image'] ['error']);
    }



    $image=$_FILES['image']['name'];
    $image_location=$_FILES['image'] ['tmp_name'];
    $image_extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $image_target="../image/".basename($image);




    // You can handle image validation here (like file size, file type, etc.)

     $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $max_file_size = 5 * 1024 * 1024; // 5MB limit

    if (!in_array($image_extension, $allowed_extensions)) {
        echo "Invalid image format. Only JPG, JPEG, PNG, and GIF are allowed.";
        exit;
    }

    if ($_FILES['image']['size'] > $max_file_size) {
        echo "Image size exceeds the maximum limit of 5MB.";
        exit;
    }
    
    try {
        // Prepare the SQL statement with placeholders
        $stmt = $PDO->prepare("INSERT INTO books (title, author, isbn, image, quantity) 
                                      VALUES (:title, :author, :isbn, :image, :quantity)");

        // Bind parameters
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':isbn', $isbn);
        $stmt->bindParam(':image', $image_target);
        $stmt->bindParam(':quantity', $quantity);

        // Move the uploaded image to the target directory
        if (move_uploaded_file($image_location, $image_target)) {
            // Execute the statement
            $stmt->execute();
           echo "<script type='text/javascript'>
            alert('Book added successfully!');
            window.location.href = 'Addbook.php';
          </script>";

          exit();

        } else {
            echo "<script type='text/javascript'>
            alert('Failed to upload image.');
          </script>";
          exit();
        }
    } catch (PDOException $e) {
        // Handle any errors with the database
        echo "Error: " . $e->getMessage();
    }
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
         <a href="\library\admin\admin dashboard.php" class="btn btn-primary">Back</a>
     </div>
 </header>
<body>

	<div class="container mt-5">
        <h2  style="text-align:center;font-size: 50px;">Add New Book</h2>
        <form action="../admin/Addbook.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>

            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" name="author" required>
            </div>

            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="text" class="form-control" id="quantity" name="quantity" required>
            </div>

            <button type="submit" class="btn btn-primary">Add Book</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>