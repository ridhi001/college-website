<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

if(isset($_POST['submit'])){
    $con = mysqli_connect("localhost", "root", "", "cse22");
    if (!$con) { die("Connection failed: " . mysqli_connect_error()); }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $stmt = mysqli_prepare($con, "INSERT INTO contact (name, email, phone, message) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $message);
    
    if(mysqli_stmt_execute($stmt)){
        header("Location: admin.php?msg=added");
        exit();
    } else {
        echo "Error adding record: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Segoe+UI&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-container { max-width: 600px; margin: 100px auto; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-title { text-align: center; margin-bottom: 30px; color: #1e3923; }
        .btn-submit { background-color: #2F5233; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-size: 16px; width: 100%; transition: background 0.3s; }
        .btn-submit:hover { background-color: #3a633f; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2 class="form-title">Add New Entry</h2>
        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" required>
            </div>
             <div class="form-group">
                <label>Message / Details</label>
                <textarea name="message" rows="5" required></textarea>
            </div>
            
            <button type="submit" name="submit" class="btn-submit">Add Details</button>
            <div style="text-align:center; margin-top:15px;">
                <a href="admin.php" style="color:#666; text-decoration:none;">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
