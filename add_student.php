<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

$duplicate_error = '';

if(isset($_POST['submit'])){
    include 'config.php';
    $con = $conn;
    if (!$con) { die("Connection failed: " . mysqli_connect_error()); }

    $roll_no = $_POST['roll_no'];
    $name    = $_POST['name'];
    $course  = $_POST['course'];
    $cgpa    = $_POST['cgpa'];

    // Check for duplicate roll number before inserting
    $check = mysqli_prepare($con, "SELECT id FROM students WHERE roll_no = ?");
    mysqli_stmt_bind_param($check, "s", $roll_no);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if(mysqli_stmt_num_rows($check) > 0){
        // Duplicate found — set error to show popup
        $duplicate_error = "Roll number '$roll_no' already exists! Please use a different roll number.";
    } else {
        $stmt = mysqli_prepare($con, "INSERT INTO students (roll_no, name, course, cgpa) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssd", $roll_no, $name, $course, $cgpa);
        if(mysqli_stmt_execute($stmt)){
            header("Location: admin.php?msg=added");
            exit();
        } else {
            $duplicate_error = "Error adding record: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student — KIIT University</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- In-page error modal — shown when duplicate roll number detected -->
  <?php if(!empty($duplicate_error)): ?>
  <div class="modal-popup visible" id="errorModal">
    <div class="modal-box">
      <div class="modal-icon modal-icon-error">&#9888;</div>
      <div class="modal-title">Duplicate Roll Number</div>
      <div class="modal-message"><?php echo htmlspecialchars($duplicate_error); ?></div>
      <button class="modal-close-btn modal-close-btn-danger" onclick="document.getElementById('errorModal').classList.remove('visible')">OK, Go Back</button>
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
          <a href="add_student.php" class="sidebar-nav-link active">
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
      <span class="page-topbar-title">Add Student</span>
      <div class="page-topbar-actions">
        <a href="admin.php" class="btn btn-sm btn-outline">← Back to Dashboard</a>
      </div>
    </div>

    <div class="page-body">
      <div class="form-page">
        <div class="form-page-header">
          <div class="form-page-title">Add New Student</div>
          <div class="form-page-sub">Fill in the details below to register a new student.</div>
        </div>

        <!-- form method and all field names preserved -->
        <form method="POST">
          <div class="form-group">
            <label class="form-label">Roll No</label>
            <input class="form-input" type="text" name="roll_no" placeholder="e.g. 22CS001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Student Name</label>
            <input class="form-input" type="text" name="name" placeholder="Full name" required>
          </div>
          <div class="form-group">
            <label class="form-label">Course</label>
            <input class="form-input" type="text" name="course" placeholder="e.g. B.Tech CSE" required>
          </div>
          <div class="form-group">
            <label class="form-label">CGPA</label>
            <input class="form-input" type="number" step="0.01" min="0" max="10" name="cgpa" placeholder="e.g. 9.5" required>
          </div>
          <div class="form-actions">
            <button type="submit" name="submit" class="btn btn-primary">Save Student</button>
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
