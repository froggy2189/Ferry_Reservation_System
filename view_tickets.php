<?php
include 'database.php';
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];
$user_query = "SELECT id FROM users WHERE username='$username'";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();
$user_id = $user['id'];
$check_column = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
if ($check_column->num_rows == 0) {
  $conn->query("ALTER TABLE bookings ADD COLUMN status VARCHAR(20) DEFAULT 'Booked'");
}
$check_ticket = $conn->query("SHOW COLUMNS FROM bookings LIKE 'ticket_code'");
if ($check_ticket->num_rows == 0) {
  $conn->query("ALTER TABLE bookings ADD COLUMN ticket_code VARCHAR(50)");
}
$check_created = $conn->query("SHOW COLUMNS FROM bookings LIKE 'created_at'");
if ($check_created->num_rows == 0) {
  $conn->query("ALTER TABLE bookings ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
}
$query = "SELECT b.id, b.status, b.ticket_code, b.booking_date, f.name, f.origin, f.destination, f.departure_date, f.price, b.payment_method 
          FROM bookings b 
          JOIN ferries f ON b.ferry_id = f.id 
          WHERE b.user_id = '$user_id'
          ORDER BY b.id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ferry Reservation - My Tickets</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>My Tickets</h1>
      <p>Manage your ferry reservations</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
      <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="reservation.php">Book Ferry</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Your Bookings</h2>
      
      <?php if ($result->num_rows == 0): ?>
        <div class="message info">
          <strong>No tickets yet!</strong><br>
          You haven't booked any tickets yet. <a href="reservation.php">Book your first ferry now!</a>
        </div>
      <?php else: ?>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Ticket Code</th>
                <th>Ferry</th>
                <th>Route</th>
                <th>Departure</th>
                <th>Payment</th>
                <th>Price</th>
                <th>Booked On</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $result->fetch_assoc()): 
                $status = $row['status'] ?? 'Booked';
                $rowClass = ($status == 'Cancelled') ? 'status-cancelled' : 'status-booked';
              ?>
              <tr class="<?= $rowClass ?>">
                <td><strong><?= htmlspecialchars($row['ticket_code'] ?? 'N/A') ?></strong></td>
                <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                <td><span class="route-badge"><?= htmlspecialchars($row['origin']) ?> → <?= htmlspecialchars($row['destination']) ?></span></td>
                <td><?= date('M d, Y', strtotime($row['departure_date'])) ?></td>
                <td><span class="payment-badge"><?= htmlspecialchars($row['payment_method']) ?></span></td>
                <td><strong style="color: #4caf50;">₱<?= number_format($row['price'], 2) ?></strong></td>
                <td><?= $row['booking_date'] ? date('M d, Y', strtotime($row['booking_date'])) : 'N/A' ?></td>
                <td>
                  <?php if($status == 'Booked'): ?>
                    <span class="status-badge status-active">✓ Booked</span>
                  <?php else: ?>
                    <span class="status-badge status-inactive">✗ Cancelled</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if($status == 'Booked'): ?>
                    <form action="cancel_booking.php" method="GET" style="margin: 0;" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <button type="submit" class="btn btn-danger btn-small">Cancel</button>
                    </form>
                  <?php else: ?>
                    <span style="color: #999;">—</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>