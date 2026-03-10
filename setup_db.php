<?php
$con = mysqli_connect("localhost", "root", "", "cse22");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Drop old table to reset schema (fresh start for CGPA)
$sql_drop = "DROP TABLE IF EXISTS students";
mysqli_query($con, $sql_drop);

// Create new table with CGPA (Decimal for precision)
$sql = "CREATE TABLE students (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    course VARCHAR(30) NOT NULL,
    cgpa DECIMAL(3,2),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($con, $sql)) {
    echo "Table 'students' reset successfully with CGPA column.";
} else {
    echo "Error creating table: " . mysqli_error($con);
}

mysqli_close($con);
?>
