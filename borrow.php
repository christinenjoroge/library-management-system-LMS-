<?php 
include "db.php";
session_start();

if (!isset($_SESSION['id'])) {
    // Redirect to login page if the session is not set
    header("Location: login.php");
    exit();
}

// Check if the user clicked "Borrow" without logging in
if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];
} else {
    echo "No book selected.";
    exit();
}

// Ensure only regular users can borrow
if ($_SESSION['role'] !== "user") {
    header("Location: admin-dashboard.php");
    exit();
}


$user_id = $_SESSION['id'];

$sql = "INSERT INTO transition (user_id, book_id, issue_date, status) 
        VALUES (:user_id, :book_id, CURRENT_DATE, :status)";

try {
    $stmt = $PDO->prepare($sql);
    $status = 'borrowed';
    
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    
    $stmt->execute();

    echo "<script type='text/javascript'>
        alert('Your request is being processed by the librarian');
        window.location.href = 'dashboard.php';
    </script>";

    exit();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

