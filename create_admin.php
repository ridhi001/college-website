<?php
$conn = mysqli_connect("localhost", "root", "", "collez");

if(!$conn){
    die("Database not connected: " . mysqli_connect_error());
}

$username = "admin";
$password = "admin123";

// Check if admin already exists
$check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
if(mysqli_num_rows($check) > 0) {
    echo "User '$username' already exists. Updating password to '$password'...<br>";
    $sql = "UPDATE admin SET password='$password' WHERE username='$username'";
} else {
    echo "Creating new user '$username'...<br>";
    $sql = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";
}

if(mysqli_query($conn, $sql)){
    echo "<h3>Success!</h3>";
    echo "Username: <strong>$username</strong><br>";
    echo "Password: <strong>$password</strong><br>";
    echo "<br><a href='login.html'>Go to Login</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
