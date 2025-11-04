<?php 
session_start(); 
include 'database.php'; 
if (!isset($_SESSION['admin_id'])) { 
  header("Location: admin_login.php"); 
  exit; 
}

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
  $ferry_id=(int)$_POST['ferry_id'];
  $d=$conn->real_escape_string($_POST['departure_date']);
  $price=(float)$_POST['price'];
  
  $conn->query("INSERT INTO ferries (name, origin, destination, departure_date, price, seating_capacity) 
                SELECT name, origin, destination, '$d', $price, seating_capacity FROM ferries WHERE id=$ferry_id");
  $msg = 'Schedule added!';
}

$ferries=$conn->query("SELECT * FROM ferries");
$all_schedules=$conn->query("SELECT * FROM ferries ORDER BY departure_date DESC LIMIT 20");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Schedules</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Manage Schedules</h1>
      <p>Set departure dates and prices</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text"><?php echo $_SESSION['admin']; ?></span>
      <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_ferries.php">Ferries</a>
        <a href="admin_reports.php">Reports</a>
        <a href="admin_logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Add New Schedule</h2>
      
      <?php if($msg): ?>
        <div class="message success"><?php echo $msg; ?></div>
      <?php endif; ?>
      
      <form method="POST" class="card">
        <div class="form-group">
          <label>Select Ferry</label>
          <select name="ferry_id" required>
            <option value="">Choose a ferry</option>
            <?php 
            $ferries_list = $conn->query("SELECT * FROM ferries"); 
            while($r=$ferries_list->fetch_assoc()): 
            ?>
              <option value="<?php echo $r['id']; ?>">
                <?php echo $r['name']; ?> (<?php echo $r['origin']; ?> → <?php echo $r['destination']; ?>)
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        
        <div class="grid grid-2">
          <div class="form-group">
            <label>Departure Date</label>
            <input type="date" name="departure_date" required>
          </div>
          
          <div class="form-group">
            <label>Price (₱)</label>
            <input type="number" step="0.01" name="price" required value="1500">
          </div>
        </div>
        
        <button type="submit" name="add">Add Schedule</button>
        <p style="font-size:13px;color:#666;margin-top:10px;">Note: This creates a new schedule entry for the selected ferry</p>
      </form>
      
      <h3>Recent Schedules</h3>
      
      <?php if($all_schedules->num_rows > 0): ?>
        <table>
          <tr>
            <th>ID</th>
            <th>Ferry</th>
            <th>Route</th>
            <th>Departure</th>
            <th>Price</th>
          </tr>
          <?php while($s=$all_schedules->fetch_assoc()): ?>
          <tr>
            <td><?php echo $s['id']; ?></td>
            <td><strong><?php echo $s['name']; ?></strong></td>
            <td><span class="route-badge"><?php echo $s['origin']; ?> → <?php echo $s['destination']; ?></span></td>
            <td><?php echo date('M d, Y', strtotime($s['departure_date'])); ?></td>
            <td><strong>₱<?php echo number_format($s['price'], 2); ?></strong></td>
          </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <div class="message info">No schedules yet.</div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>