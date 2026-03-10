<?php
include 'config.php';
$con = $conn;

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Successfully connected to database 'collez'.<br>";
}

$sql = "SELECT * FROM students";
$result = mysqli_query($con, $sql);

if ($result) {
    echo "Query 'SELECT * FROM students' successful.<br>";
    if (mysqli_num_rows($result) > 0) {
        echo "Found " . mysqli_num_rows($result) . " records:<br>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "ID: " . $row['id'] . " - Roll No: " . $row['roll_no'] . " - Name: " . $row['name'] . "<br>";
        }
    } else {
        echo "Table 'students' exists but is empty.<br>";
    }
} else {
    echo "Query failed: " . mysqli_error($con) . "<br>";
    echo "Please ensure the 'students' table exists in 'collez' database with correct columns.";
}
mysqli_close($con);
?>
