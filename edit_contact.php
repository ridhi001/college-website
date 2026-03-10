<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit();
}

$con = mysqli_connect("localhost", "root", "", "cse22");
if (!$con) { die("Connection failed: " . mysqli_connect_error()); }

$id = $_GET['id'] ?? null;
$row = null;

// Handle Form Submission
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $stmt = mysqli_prepare($con, "UPDATE contact SET name=?, email=?, phone=?, message=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $message, $id);

    if(mysqli_stmt_execute($stmt)){
        header("Location: admin.php?msg=updated");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}

// Fetch Existing Data
if($id){
    $stmt = mysqli_prepare($con, "SELECT * FROM contact WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Contact — KIIT University</title>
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
      <span class="page-topbar-title">Edit Contact Message</span>
      <div class="page-topbar-actions">
        <a href="admin.php" class="btn btn-sm btn-outline">← Back to Dashboard</a>
      </div>
    </div>

    <div class="page-body">
      <div class="form-page">
        <div class="form-page-header">
          <div class="form-page-title">Edit Contact Submission</div>
          <div class="form-page-sub">Update the contact message details below.</div>
        </div>

        <?php if($row): ?>
        <!-- form method and all field names preserved -->
        <form method="POST">
          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

          <div class="form-group">
            <label class="form-label">Name</label>
            <input class="form-input" type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input class="form-input" type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input class="form-input" type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Message</label>
            <textarea class="form-textarea" name="message" rows="5" required><?php echo htmlspecialchars($row['message']); ?></textarea>
          </div>
          <div class="form-actions">
            <button type="submit" name="update" class="btn btn-primary">Update Message</button>
            <a href="admin.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>
        <?php else: ?>
          <div class="notice notice-error">Record not found!</div>
          <a href="admin.php" class="btn btn-outline" style="margin-top:16px;">Back to Dashboard</a>
        <?php endif; ?>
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
