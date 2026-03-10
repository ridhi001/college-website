<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

include 'config.php';
$con = $conn;
$id = $_GET['id'];
$row = [];

if($id){
    $sql = "SELECT * FROM students WHERE id=$id";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
}

$edit_error = '';

if(isset($_POST['update'])){
    $roll_no = $_POST['roll_no']; // Get new Roll No
    $name = $_POST['name'];
    $course = $_POST['course'];
    $cgpa = $_POST['cgpa'];

    // Update query: Change Roll No
    $update_sql = "UPDATE students SET roll_no='$roll_no', name='$name', course='$course', cgpa='$cgpa' WHERE id=$id";

    if(mysqli_query($con, $update_sql)){
        header("Location: admin.php?msg=updated");
        exit();
    } else {
        $error_msg = mysqli_error($con);
        if(strpos($error_msg, 'Duplicate entry') !== false) {
            $edit_error = "Roll No '$roll_no' already exists! Please use a different roll number.";
        } else {
            $edit_error = "Error: " . $error_msg;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student — KIIT University</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- In-page error modal — shown on duplicate or DB error -->
  <?php if(!empty($edit_error)): ?>
  <div class="modal-popup visible" id="editErrorModal">
    <div class="modal-box">
      <div class="modal-icon modal-icon-error">&#9888;</div>
      <div class="modal-title">Update Failed</div>
      <div class="modal-message"><?php echo htmlspecialchars($edit_error); ?></div>
      <button class="modal-close-btn modal-close-btn-danger" onclick="document.getElementById('editErrorModal').classList.remove('visible')">OK, Fix It</button>
    </div>
  </div>
  <?php endif; ?>

  <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open navigation">&#9776;</button>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-name">KIIT University</div>
      <div class="sidebar-brand-sub">Admin Control Panel</div>
    </div>
    <div class="sidebar-section-label">Dashboard</div>
    <nav class="sidebar-nav">
      <ul>
        <li class="sidebar-nav-item">
          <a href="admin.php" class="sidebar-nav-link">
            <span class="nav-icon">☰</span> Students
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="add_student.php" class="sidebar-nav-link">
            <span class="nav-icon">＋</span> Add Student
          </a>
        </li>
      </ul>
    </nav>
    <div class="sidebar-section-label">Site</div>
    <nav class="sidebar-nav">
      <ul>
        <li class="sidebar-nav-item">
          <a href="index.html" class="sidebar-nav-link">
            <span class="nav-icon">⌂</span> View Site
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="logout.php" class="sidebar-nav-link" style="color:#f87171;">
            <span class="nav-icon">⏻</span> Logout
          </a>
        </li>
      </ul>
    </nav>
    <div class="sidebar-footer">© 2026 KIIT University</div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="page-topbar">
      <span class="page-topbar-title">Edit Student</span>
      <div class="page-topbar-actions">
        <a href="admin.php" class="btn btn-sm btn-outline">← Back to Dashboard</a>
      </div>
    </div>

    <div class="page-body">
      <div class="form-page">
        <div class="form-page-header">
          <div class="form-page-title">Edit Student Details</div>
          <div class="form-page-sub">Update the information for this student record.</div>
        </div>

        <!-- form method and all field names preserved -->
        <form method="POST">
          <div class="form-group">
            <label class="form-label">Roll No</label>
            <input class="form-input" type="text" name="roll_no" value="<?php echo $row['roll_no']; ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Student Name</label>
            <input class="form-input" type="text" name="name" value="<?php echo $row['name']; ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Course</label>
            <input class="form-input" type="text" name="course" value="<?php echo $row['course']; ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">CGPA</label>
            <input class="form-input" type="number" step="0.01" min="0" max="10" name="cgpa" value="<?php echo $row['cgpa']; ?>" required>
          </div>
          <div class="form-actions">
            <button type="submit" name="update" class="btn btn-primary">Update Details</button>
            <a href="admin.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-brand">KIIT — Admin Dashboard</div>
        <div class="footer-copy">© 2026 KIIT University</div>
      </div>
    </footer>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');
    toggle.addEventListener('click', () => { sidebar.classList.add('open'); overlay.classList.add('visible'); });
    overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('visible'); });
  </script>

</body>
</html>
