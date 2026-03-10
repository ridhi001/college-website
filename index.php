<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

<h2>Student List</h2>

<table border="1">
<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>Course</th>
    <th>CGPA</th>
</tr>

<?php
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['roll_no']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['course']; ?></td>
    <td><?php echo $row['cgpa']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
