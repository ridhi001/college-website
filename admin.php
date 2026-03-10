<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — KIIT University</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- Mobile sidebar toggle -->
  <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open navigation">&#9776;</button>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- ===================== SIDEBAR ===================== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-name">KIIT University</div>
      <div class="sidebar-brand-sub">Admin Control Panel</div>
    </div>

    <div class="sidebar-section-label">Dashboard</div>
    <nav class="sidebar-nav">
      <ul>
        <li class="sidebar-nav-item">
          <a href="admin.php" class="sidebar-nav-link active">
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
          <a href="logout.php" class="sidebar-nav-link" style="color: #f87171;">
            <span class="nav-icon">⏻</span> Logout
          </a>
        </li>
      </ul>
    </nav>

    <div class="sidebar-footer">© 2026 KIIT University</div>
  </aside>
  <!-- ===================== /SIDEBAR ===================== -->

  <!-- ===================== MAIN CONTENT ===================== -->
  <div class="main-content">

    <div class="page-topbar">
      <span class="page-topbar-title">Student Management System</span>
      <div class="page-topbar-actions">
        <a href="add_student.php" class="btn btn-sm btn-primary">+ Add Student</a>
        <a href="logout.php" class="btn btn-sm btn-outline" style="color: var(--color-danger); border-color: var(--color-danger);">Logout</a>
      </div>
    </div>

    <div class="page-body-wide">

      <?php
      include 'config.php';
      $con = $conn; // Alias to match existing code usage
      if (!$con) {
          echo '<div class="notice notice-error">Connection failed: ' . mysqli_connect_error() . '</div>';
      }

      // Debug: Check if table exists
      $check_table = mysqli_query($con, "SHOW TABLES LIKE 'students'");
      if(mysqli_num_rows($check_table) == 0) {
          echo "<div class='notice notice-warning'>
                  <strong>Table 'students' not found.</strong> Attempting to create automatically…
                </div>";
          $sql_create = "CREATE TABLE IF NOT EXISTS students (
              id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
              roll_no VARCHAR(50) NOT NULL,
              name VARCHAR(50) NOT NULL,
              course VARCHAR(30) NOT NULL,
              cgpa DECIMAL(3,2),
              reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
          )";
          if(mysqli_query($con, $sql_create)) {
              echo "<div class='notice notice-success'>Table 'students' created successfully. Please refresh the page.</div>";
          } else {
              echo "<div class='notice notice-error'>Failed to create table: " . mysqli_error($con) . "</div>";
          }
      }
      ?>

      <!-- Toolbar: Search + Actions -->
      <div class="toolbar">
        <div class="toolbar-title">All Students</div>
        <div class="toolbar-actions">
          <!-- Search form — action and field names preserved -->
          <form action="admin.php" method="GET" class="search-bar">
            <input type="text"
                   name="search"
                   class="search-bar-input"
                   placeholder="Search by Roll No or Name"
                   value="<?php if(isset($_GET['search'])){echo htmlspecialchars($_GET['search']); } ?>">
            <button type="submit" class="search-bar-btn">Search</button>
          </form>
        </div>
      </div>

      <?php
      $search_query = "";
      if(isset($_GET['search']) && !empty($_GET['search'])){
          $filtervalues = $_GET['search'];
          $search_query = " WHERE name LIKE '%$filtervalues%' OR roll_no LIKE '%$filtervalues%'";
      }

      $sql = "SELECT * FROM students $search_query";
      $result = mysqli_query($con, $sql);

      if ($result && mysqli_num_rows($result) > 0) {
          echo "<div class='data-table-wrapper'>
                  <table class='data-table'>
                    <thead>
                      <tr>
                        <th>Roll No.</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>CGPA</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>";

          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td><strong style='color:var(--color-text-primary)'>" . htmlspecialchars($row['roll_no']) . "</strong></td>
                      <td>" . htmlspecialchars($row['name']) . "</td>
                      <td>" . htmlspecialchars($row['course']) . "</td>
                      <td><span class='cgpa-value'>" . $row['cgpa'] . "</span></td>
                      <td>
                        <a href='edit_student.php?id=" . $row['id'] . "' class='table-action table-action-edit'>Edit</a>
                        <a href='delete_student.php?id=" . $row['id'] . "' class='table-action table-action-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                      </td>
                    </tr>";
          }
          echo "</tbody></table></div>";
      } else {
          echo "<div class='empty-state'>
                  <div class='empty-state-title'>No student records found.</div>
                  <p>Add a student to get started.</p>
                </div>";
      }
      mysqli_close($con);
      ?>

    </div><!-- /page-body-wide -->

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-brand">KIIT — Admin Dashboard</div>
        <div class="footer-copy">© 2026 KIIT University</div>
      </div>
    </footer>

  </div>
  <!-- ===================== /MAIN CONTENT ===================== -->

  <script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');
    toggle.addEventListener('click', () => { sidebar.classList.add('open'); overlay.classList.add('visible'); });
    overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('visible'); });
  </script>

</body>
</html>
