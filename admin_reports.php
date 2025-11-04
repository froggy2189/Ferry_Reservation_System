<?php 
session_start(); 
include 'database.php'; 
if (!isset($_SESSION['admin_id'])) { 
  header("Location: admin_login.php"); 
  exit; 
}

$date = $_GET['date'] ?? date('Y-m-d');

$sales_query = "SELECT COUNT(*) AS tickets, SUM(f.price) AS total 
                FROM bookings b 
                JOIN ferries f ON b.ferry_id=f.id 
                WHERE DATE(b.booking_date)='$date'";
$sales = $conn->query($sales_query)->fetch_assoc();

$manifest = $conn->query("SELECT b.ticket_code, b.status, u.username, f.name, f.origin, f.destination, f.price 
                          FROM bookings b 
                          JOIN users u ON b.user_id=u.id 
                          JOIN ferries f ON b.ferry_id=f.id 
                          WHERE DATE(b.booking_date)='$date'
                          ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reports</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Sales Reports</h1>
      <p>View bookings and revenue</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text"><?php echo $_SESSION['admin']; ?></span>
      <div class="nav-links">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_ferries.php">Ferries</a>
        <a href="admin_schedules.php">Schedules</a>
        <a href="admin_logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Reports for <?php echo date('F d, Y', strtotime($date)); ?></h2>
      
      <form method="GET" class="card" style="display:flex;gap:15px;align-items:flex-end;">
        <div class="form-group" style="flex:1;margin:0;">
          <label>Select Date</label>
          <input type="date" name="date" value="<?php echo $date; ?>">
        </div>
        <button type="submit">Show Report</button>
      </form>
      
      <div class="grid grid-2">
        <div class="card">
          <div class="card-header">Total Tickets</div>
          <div class="card-body">
            <p style="font-size:36px;font-weight:bold;color:#667eea;margin:10px 0;">
              <?php echo $sales['tickets'] ?? 0; ?>
            </p>
            <p>Bookings on this date</p>
          </div>
        </div>
        
        <div class="card">
          <div class="card-header">Total Revenue</div>
          <div class="card-body">
            <p style="font-size:36px;font-weight:bold;color:#28a745;margin:10px 0;">
              ₱<?php echo number_format($sales['total'] ?? 0, 2); ?>
            </p>
            <p>Total sales</p>
          </div>
        </div>
      </div>
      
      <h3>Passenger Manifest</h3>
      
      <?php if($manifest->num_rows > 0): ?>
        <table>
          <tr>
            <th>Ticket Code</th>
            <th>Passenger</th>
            <th>Ferry</th>
            <th>Route</th>
            <th>Price</th>
            <th>Status</th>
          </tr>
          <?php while($m=$manifest->fetch_assoc()): ?>
          <tr class="<?php echo ($m['status'] == 'Cancelled') ? 'status-cancelled' : 'status-booked'; ?>">
            <td><strong><?php echo $m['ticket_code']; ?></strong></td>
            <td><?php echo $m['username']; ?></td>
            <td><?php echo $m['name']; ?></td>
            <td><span class="route-badge"><?php echo $m['origin']; ?> → <?php echo $m['destination']; ?></span></td>
            <td><strong>₱<?php echo number_format($m['price'], 2); ?></strong></td>
            <td>
              <?php if($m['status'] == 'Cancelled'): ?>
                <span class="status-badge status-inactive">Cancelled</span>
              <?php else: ?>
                <span class="status-badge status-active">Booked</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </table>
      <?php else: ?>
        <div class="message info">No bookings found for this date.</div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>