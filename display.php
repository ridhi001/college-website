<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Submissions — KIIT University</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open navigation">&#9776;</button>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- SIDEBAR -->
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
          <a href="index.html#contact" class="sidebar-nav-link">
            <span class="nav-icon">✉</span> Contact
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="display.php" class="sidebar-nav-link active">
            <span class="nav-icon">☰</span> Submissions
          </a>
        </li>
      </ul>
    </nav>
    <div class="sidebar-footer">© 2026 KIIT University</div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="page-topbar">
      <span class="page-topbar-title">Contact Submissions</span>
      <div class="page-topbar-actions">
        <a href="index.html#contact" class="btn btn-sm btn-outline">← Back to Site</a>
      </div>
    </div>

    <div class="page-body-wide">

      <div class="toolbar">
        <div class="toolbar-title">All Contact Submissions</div>
      </div>

      <?php
      $con = mysqli_connect("localhost", "root", "", "cse22");

      if (!$con) {
          echo "<div class='notice notice-error'>Connection failed: " . mysqli_connect_error() . "</div>";
      } else {
          $sql = "SELECT * FROM contact";
          $result = mysqli_query($con, $sql);

          if ($result && mysqli_num_rows($result) > 0) {
              echo "<div class='data-table-wrapper'>
                      <table class='data-table'>
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                          </tr>
                        </thead>
                        <tbody>";
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>
                          <td><strong style='color:var(--color-text-primary)'>" . htmlspecialchars($row['name']) . "</strong></td>
                          <td>" . htmlspecialchars($row['email']) . "</td>
                          <td>" . htmlspecialchars($row['phone']) . "</td>
                          <td style='max-width:320px; white-space:pre-wrap; word-break:break-word;'>" . htmlspecialchars($row['message']) . "</td>
                        </tr>";
              }
              echo "</tbody></table></div>";
          } else {
              echo "<div class='empty-state'>
                      <div class='empty-state-title'>No submissions yet.</div>
                      <p>Contact form submissions will appear here.</p>
                    </div>";
          }
          mysqli_close($con);
      }
      ?>

    </div><!-- /page-body-wide -->

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-brand">KIIT — Contact Submissions</div>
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
