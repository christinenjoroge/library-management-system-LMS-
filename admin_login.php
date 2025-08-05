<?php
include "header.php";
include "db.php";


session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect username and password from POST
    $username = $_POST['username'];
    $password = $_POST['password'];
try{
    // Prepare SQL query to fetch admin details
    $stmt = $PDO->prepare("SELECT id, password FROM admins WHERE username=:username");

   $stmt->bindParam(':username', $username);

    $stmt->execute(); // Execute the statement

// fetch result 
$admin=$stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {

        // Compare the submitted password with the password from the database
        if ($password === $admin['password']) {
            // If passwords match, store session and redirect
            $_SESSION['id'] =$admin['id'];
            header("Location:\library\admin\admin dashboard.php");
            exit();
        } else {
            // If password is incorrect
            echo "Invalid credentials!";
        }
    } else {
        // If no user found with the given username
        echo "Admin not found!";
    }

}     catch (PDOException $e) {
            // Handle database connection errors
            echo "Database error: " . $e->getMessage();
        }

}
?>


<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card" style="width: 100%; max-width: 400px;" >
            <div class="card-header text-center">
                <h4>Admin</h4>
            </div>
            <div class="card-body">
                <form action="admin_login.php" method="POST">

                    <!-- Name input -->
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>

                    <!-- Password input -->
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <!-- Submit button -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </body>
</html>