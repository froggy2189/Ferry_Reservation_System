<?php
include 'database.php';
session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $conn->real_escape_string(trim($_POST['username']));
  $password = trim($_POST['password']);

  $r = $conn->query("SELECT * FROM users WHERE username='$username' LIMIT 1");
  if ($r && $r->num_rows === 1) {
    $u = $r->fetch_assoc();
    if (password_verify($password, $u['password'])) {
      $_SESSION['user_id'] = $u['id'];
      $_SESSION['username'] = $u['username'];
      header("Location: home.php");
      exit();
    } else $err = "Wrong password.";
  } else $err = "User not found.";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ferry Reservation - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container small-container">
    <div class="header">
      <h1>Ferry Reservation</h1>
      <p>Welcome back! Please login to continue</p>
    </div>
    
    <div class="form-container">
      <?php if ($err): ?>
        <div class="message error"><?php echo htmlspecialchars($err); ?></div>
      <?php endif; ?>
      
      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required placeholder="Enter your username">
        </div>
        
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required placeholder="Enter your password">
        </div>
        
        <button type="submit">Login</button>
      </form>
      
      <div class="text-center mt-20">
        Don't have an account? <a href="register.php">Create one here</a>
      </div>
    </div>
  </div>
</body>
</html>