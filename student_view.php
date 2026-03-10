<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student View — KIIT University</title>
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
      <div class="sidebar-brand-sub">Student Information Portal</div>
    </div>

    <div class="sidebar-section-label">Navigation</div>
    <nav class="sidebar-nav">
      <ul>
        <li class="sidebar-nav-item">
          <a href="index.html" class="sidebar-nav-link">
            <span class="nav-icon">⌂</span> Home
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="student_view.php" class="sidebar-nav-link active">
            <span class="nav-icon">☑</span> Student View
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="admin.html" class="sidebar-nav-link">
            <span class="nav-icon">⚙</span> Admin Panel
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
      <span class="page-topbar-title">Student Information Portal</span>
    </div>

    <div class="page-body">

      <div class="lookup-shell">
        <div class="section-header" style="text-align:center;">
          <div class="section-label">Portal</div>
          <h1 class="section-title">View Student Details</h1>
          <p class="section-desc" style="margin: 12px auto 0;">Enter your Roll Number below to view your academic details.</p>
        </div>

        <!-- form action and field names preserved -->
        <form action="student_view.php" method="GET" class="lookup-search">
          <input type="text"
                 name="roll_no"
                 class="form-input"
                 placeholder="Enter Roll Number (e.g. 22CS001)"
                 value="<?php if(isset($_GET['roll_no'])){echo htmlspecialchars($_GET['roll_no']); } ?>"
                 required>
          <button type="submit" class="btn btn-primary">View Details</button>
        </form>
      </div>

      <?php
      if (isset($_GET['roll_no']) && !empty(trim($_GET['roll_no']))) {
          include 'config.php';
          $con = $conn;

          if (!$con) {
              echo "<div class='notice notice-error'>Connection failed: " . mysqli_connect_error() . "</div>";
          } else {
              $roll_no = mysqli_real_escape_string($con, trim($_GET['roll_no']));
              $sql = "SELECT id, roll_no, name, course, cgpa FROM students WHERE roll_no = '$roll_no'";
              $result = mysqli_query($con, $sql);

              if ($result && mysqli_num_rows($result) > 0) {
                  $student = mysqli_fetch_assoc($result);
                  ?>
                  <div class="profile-card">
                    <div class="profile-card-header">
                      <div class="profile-card-title">Student Profile</div>
                    </div>
                    <table class="profile-table">
                      <tr>
                        <td>Roll Number</td>
                        <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                      </tr>
                      <tr>
                        <td>Full Name</td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                      </tr>
                      <tr>
                        <td>Course / Program</td>
                        <td><?php echo htmlspecialchars($student['course']); ?></td>
                      </tr>
                      <tr>
                        <td>CGPA (Current)</td>
                        <td><span class="cgpa-value"><?php echo htmlspecialchars($student['cgpa']); ?></span></td>
                      </tr>
                    </table>
                  </div>
                  <?php
              } else {
                  echo "<div class='notice notice-error' style='max-width:560px; margin:var(--space-xl) auto 0;'>
                          <strong>No Record Found.</strong> We could not find any student matching the Roll Number: <strong>" . htmlspecialchars($_GET['roll_no']) . "</strong>
                        </div>";
              }
              mysqli_close($con);
          }
      }
      ?>

    </div><!-- /page-body -->

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-brand">KIIT — Student Information Portal</div>
        <div class="footer-copy">© 2026 KIIT University · Bhubaneswar, Odisha, India</div>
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
