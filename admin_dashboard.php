<?php 
session_start(); 
include 'database.php';
if (!isset($_SESSION['admin_id'])) { 
  header("Location: admin_login.php"); 
  exit; 
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Admin Dashboard</h1>
      <p>Manage ferry system</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text"><?php echo $_SESSION['admin']; ?></span>
      <div class="nav-links">
        <a href="admin_ferries.php">Ferries</a>
        <a href="admin_schedules.php">Schedules</a>
        <a href="admin_reports.php">Reports</a>
        <a href="admin_logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Admin Panel</h2>
      
      <div class="grid grid-3">
        <div class="card">
          <div class="card-header">Manage Ferries</div>
          <div class="card-body">
            <p>Add, edit, or remove ferry vessels</p>
            <a href="admin_ferries.php" class="btn btn-primary mt-20">Manage</a>
          </div>
        </div>
        
        <div class="card">
          <div class="card-header">Schedules</div>
          <div class="card-body">
            <p>Set departure times and prices</p>
            <a href="admin_schedules.php" class="btn btn-primary mt-20">Manage</a>
          </div>
        </div>
        
        <div class="card">
          <div class="card-header">Reports</div>
          <div class="card-body">
            <p>View sales and passenger manifest</p>
            <a href="admin_reports.php" class="btn btn-primary mt-20">View Reports</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>