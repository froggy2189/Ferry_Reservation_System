<?php 
session_start(); 
include 'database.php'; 
if (!isset($_SESSION['admin_id'])) { 
  header("Location: admin_login.php"); 
  exit; 
}

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
  $name=$conn->real_escape_string($_POST['name']);
  $origin=$conn->real_escape_string($_POST['origin']);
  $destination=$conn->real_escape_string($_POST['destination']);
  $date=$conn->real_escape_string($_POST['departure_date']);
  $price=(float)$_POST['price'];

  $conn->query("INSERT INTO ferries (name, origin, destination, departure_date, price) VALUES ('$name','$origin','$destination','$date',$price)");
  $msg = 'Ferry added successfully!';
}

$res = $conn->query("SELECT * FROM ferries ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Ferries</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Manage Ferries</h1>
      <p>Add and manage ferry vessels</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text"><?php echo $_SESSION['admin']; ?></span>
      <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_schedules.php">Schedules</a>
        <a href="admin_reports.php">Reports</a>
        <a href="admin_logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Add New Ferry</h2>
      
      <?php if($msg): ?>
        <div class="message success"><?php echo $msg; ?></div>
      <?php endif; ?>
      
      <form method="POST" class="card">
        <div class="grid grid-2">
          <div class="form-group">
            <label>Ferry Name</label>
            <input type="text" name="name" required placeholder="MV Pearl of the Sea">
          </div>
          
          <div class="form-group">
            <label>Departure Date</label>
            <input type="date" name="departure_date" required>
          </div>
        </div>
        
        <div class="grid grid-2">
          <div class="form-group">
            <label>Origin</label>
            <select name="origin" required>
              <option value="">Select Origin</option>
              <option value="Manila">Manila</option>
              <option value="Cebu">Cebu</option>
              <option value="Davao">Davao</option>
              <option value="Iloilo">Iloilo</option>
              <option value="Zamboanga">Zamboanga</option>
              <option value="Bacolod">Bacolod</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Destination</label>
            <select name="destination" required>
              <option value="">Select Destination</option>
              <option value="Manila">Manila</option>
              <option value="Cebu">Cebu</option>
              <option value="Davao">Davao</option>
              <option value="Iloilo">Iloilo</option>
              <option value="Zamboanga">Zamboanga</option>
              <option value="Bacolod">Bacolod</option>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <label>Price (₱)</label>
          <input type="number" name="price" step="0.01" required value="1500" placeholder="1500.00">
        </div>
        
        <button type="submit" name="add">Add Ferry</button>
      </form>
      
      <h3>Existing Ferries</h3>
      
      <?php if($res->num_rows > 0): ?>
        <table>
          <tr>
            <th>ID</th>
            <th>Ferry Name</th>
            <th>Route</th>
            <th>Departure</th>
            <th>Price</th>
          </tr>
          <?php while($f=$res->fetch_assoc()): ?>
          <tr>
            <td><?php echo $f['id']; ?></td>
            <td><strong><?php echo $f['name']; ?></strong></td>
            <td><span class="route-badge"><?php echo $f['origin']; ?> → <?php echo $f['destination']; ?></span></td>
            <td><?php echo date('M d, Y', strtotime($f['departure_date'])); ?></td>
            <td><strong>₱<?php echo number_format($f['price'], 2); ?></strong></td>
          </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <div class="message info">No ferries added yet.</div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>