<?php

include "db.php";
include "header.php";

session_start(); // Start the session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // Only process if the form is submitted
    // Check if email and password are set in the POST array
    if (isset($_POST['Emailaddress']) && isset($_POST['password'])) {  
        // Sanitize input
        $email = filter_var($_POST['Emailaddress'], FILTER_SANITIZE_EMAIL); 
        $password = $_POST['password'];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email format.";
            exit();
        }

        // Database connection
        try {
            // Prepare SQL query to avoid SQL injection
            $sql = "SELECT * FROM Users WHERE email = :email";
            $stmt = $PDO->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            // Check if the email exists
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // If user found, verify password
                if (password_verify($password, $row['password'])) {
                    // Password is correct, regenerate session ID
                    session_regenerate_id(true);

                    // Set session variables
                    $_SESSION['id'] = $row['id'];
                    $_SESSION['role'] = $row['role'];


                       if (!empty($_POST['book_id'])) {
                    $_SESSION['book_id'] = $_POST['book_id'];
                }


                    if(isset($_SESSION['book_id'])){
                        $book_id=$_SESSION['book_id'];
                        unset($_SESSION['book_id']);

                    header("Location:borrow.php?book_id=".urldecode($book_id));

                    }else{
                        header("Location:dashboard.php");

                          exit();
                       
                    }

                      } else {
                    // Incorrect password
                    echo "Invalid credentials.";
                }
            } else {
                // No user found with that email
                echo "User not found.";
            }
        } catch (PDOException $e) {
            // Handle database connection errors
            echo "Database error: " . $e->getMessage();
        }
    } else {
        // If email or password is not set, redirect with error
        echo "Missing fields: Please provide both email and password.";
    }
}



?>


<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card" style="width: 100%; max-width: 400px;" >
            <div class="card-header text-center">
                <h4>Login</h4>
            </div>
            <div class="card-body">
                <form action="#" method="POST">
                    <!-- Name input -->
                    <div class="mb-3">
                        <input type="email" name="Emailaddress" class="form-control" placeholder="Email" required>
                    </div>

                    <!-- Password input -->
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    
                    <!-- Hidden role input -->
                    <input type="text" name="role" value="user" hidden>

                    <input type="hidden"name="book_id"value="<?$book_id?>">

                    <!-- Submit button -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
