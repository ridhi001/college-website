<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

include 'config.php';
$con = $conn;
$id = $_GET['id'];

if($id){
    $sql = "DELETE FROM students WHERE id=$id";
    if(mysqli_query($con, $sql)){
        header("Location: admin.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    header("Location: admin.php");
}
?>
