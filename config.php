<?php
$conn = mysqli_connect("localhost", "root", "", "collez");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
