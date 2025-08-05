<?php
// Include the db.php file from the 'includes' folder
include "db.php"; // Adjust this path based on your folder structure
include "header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data 
    $name = $_POST['name'];
    $email = $_POST['Emailaddress'];
    $role = $_POST['role'];
    $password = $_POST['password']; 

    // Sanitize the inputs
   $name = preg_replace('/[^a-zA-Z\s]/', '', $name);
    $email = preg_replace('/[^\w\.\@\-\_]/', '', $email);
    $role = $_POST['role'];
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    // Validate the email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }


    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
        echo "Password must be at least 8 characters long and include:
            1. One uppercase letter
            2. One lowercase letter
            3. One number
            4. One special character (e.g., !, @, #, $, %, etc.)";
        exit;
    }

    // Hash the password before storing it in the database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query with placeholders
    $sql = "INSERT INTO Users (name, email, role, password) VALUES (:name, :email, :role, :password)";

    try {
        // Prepare the statement
        $stmt = $PDO->prepare($sql);

        // Bind the parameters to the placeholders
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':password', $hashed_password); // Binding the hashed password

        // Execute the query
        $stmt->execute();

        echo "You have registered successfully!";
    } catch (PDOException $e) {
        // Catch the exception and display an error message
        echo "Connection failed: " . $e->getMessage();
    }
}
?>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card" style="width: 100%; max-width: 400px;" >
            <div class="card-header text-center">
                <h4>Register</h4>
            </div>
            <div class="card-body">
                <form action="register.php" method="POST">
                    <!-- Name input -->
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    
                    <!-- Email input -->
                    <div class="mb-3">
                        <input type="email" name="Emailaddress" class="form-control" placeholder="Email" required>
                    </div>
                    
                    <!-- Password input -->
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    
                    <!-- Hidden role input -->
                    <input type="text" name="role" value="user"hidden>

                    <!-- Submit button -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



</html>
</body>
