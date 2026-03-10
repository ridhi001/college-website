<?php

$con = mysqli_connect("localhost", "root", "", "cse22");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$txtName = $_POST['txtName'] ?? '';
$txtEmail = $_POST['txtEmail'] ?? '';
$txtPhone = $_POST['txtPhone'] ?? '';
$txtMessage = $_POST['txtMessage'] ?? '';

$sql = "INSERT INTO contact (name, email, phone, message)
        VALUES ('$txtName', '$txtEmail', '$txtPhone', '$txtMessage')";

$rs = mysqli_query($con, $sql);

if ($rs) {
    echo "Contact Records Inserted";
} else {
    echo "Error: " . mysqli_error($con);
}

mysqli_close($con);
?>
