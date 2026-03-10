<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "collez");

if(!$conn){
    die("Database not connected");
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $_SESSION['admin'] = $username;
    header("Location: admin.php");
}else{
    echo "❌ Invalid username or password";
}
?>
