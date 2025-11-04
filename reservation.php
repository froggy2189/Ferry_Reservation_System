<?php
include 'database.php';
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Book Ferry</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Book a Ferry</h1>
      <p>Find your ferry</p>
    </div>
    
    <div class="nav">
      <span class="welcome-text"><?php echo $_SESSION['username']; ?></span>
      <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="view_tickets.php">My Tickets</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
    
    <div class="content">
      <h2>Search Ferries</h2>
      
      <form method="POST" class="card">
        <div class="grid grid-2">
          <div class="form-group">
            <label>From:</label>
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
            <label>To:</label>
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
          <label>Payment:</label>
          <select name="payment_method" required>
            <option value="">Select Payment</option>
            <option value="Cash on Site">Cash on Site</option>
            <option value="GCash">GCash</option>
            <option value="PayPal">PayPal</option>
            <option value="Credit Card">Credit Card</option>
          </select>
        </div>

        <button type="submit" name="search">Find Ferry</button>
      </form>

      <?php
      if (isset($_POST['search'])) {
        $origin = $_POST['origin'];
        $destination = $_POST['destination'];
        $payment_method = $_POST['payment_method'];

        if ($origin == $destination) {
          echo "<div class='message error'>Origin and destination must be different!</div>";
        } else {
          $sql = "SELECT * FROM ferries WHERE origin='$origin' AND destination='$destination'";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            echo "<h3>Available Ferries</h3>";
            while ($row = $result->fetch_assoc()) {
              echo "<div class='ferry-item'>";
              echo "<div class='ferry-name'>" . $row['name'] . "</div>";
              echo "<div class='ferry-route'>" . $row['origin'] . " → " . $row['destination'] . "</div>";
              echo "<p>Departure: " . date('M d, Y', strtotime($row['departure_date'])) . "</p>";
              echo "<p>Payment: " . $payment_method . "</p>";
              echo "<div class='ferry-price'>₱" . number_format($row['price'], 2) . "</div>";
              echo "<form method='POST' action='book_ticket.php'>";
              echo "<input type='hidden' name='ferry_id' value='" . $row['id'] . "'>";
              echo "<input type='hidden' name='payment_method' value='" . $payment_method . "'>";
              echo "<button type='submit' class='btn btn-success'>Book Now</button>";
              echo "</form>";
              echo "</div>";
            }
          } else {
            echo "<div class='message info'>No ferries found for this route.</div>";
          }
        }
      }
      ?>
    </div>
  </div>
</body>
</html>