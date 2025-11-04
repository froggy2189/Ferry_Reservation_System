<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$booking_id = (int)($_GET['id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$r = $conn->query("SELECT * FROM bookings WHERE id=$booking_id AND user_id=$user_id LIMIT 1");

if (!$r || $r->num_rows === 0) {
  $error = "Invalid request.";
} else {
  $row = $r->fetch_assoc();
  if ($row['status'] !== 'Booked') {
    $error = "Cannot cancel.";
  } else {
    $conn->query("UPDATE bookings SET status='Cancelled' WHERE id=$booking_id");
    $success = true;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Cancel Booking</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container small-container">
    <div class="header">
      <h1><?php echo isset($success) ? 'Cancelled' : 'Error'; ?></h1>
      <p><?php echo isset($success) ? 'Booking cancelled' : 'Unable to cancel'; ?></p>
    </div>
    
    <div class="content">
      <?php if (isset($success)): ?>
        <div class="message success">
          Your booking has been cancelled.
        </div>
      <?php else: ?>
        <div class="message error">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>
      
      <div class="text-center mt-20">
        <a href="view_tickets.php" class="btn btn-primary">Back to Tickets</a>
        <a href="reservation.php" class="btn btn-success">Book Again</a>
      </div>
    </div>
  </div>
</body>
</html>