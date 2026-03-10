<?php
session_start();

// Ensure user is authorized
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

if(isset($_GET['id'])){
    $con = mysqli_connect("localhost", "root", "", "cse22");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $id = $_GET['id'];
    
    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($con, "DELETE FROM contact WHERE id = ?"); // Assuming 'id' is the primary key
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if(mysqli_stmt_execute($stmt)){
        header("Location: admin.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);
} else {
    header("Location: admin.php");
}
?>
