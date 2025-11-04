<?php
include 'database.php';
session_start();

$msg = '';
$msg_type = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $conn->real_escape_string(trim($_POST['username']));
  $email = $conn->real_escape_string(trim($_POST['email'] ?? ''));
  $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

  $exists = $conn->query("SELECT id FROM users WHERE username='$username' LIMIT 1");
  if ($exists && $exists->num_rows > 0) {
    $msg = "Username already taken.";
    $msg_type = 'error';
  } else {
    $conn->query("INSERT INTO users (username, password, email) VALUES ('$username','$password','$email')");
    $msg = "Account created! You can now login.";
    $msg_type = 'success';
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - Ferry Booking</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container small-container">
    <div class="header">
      <h1>Create Account</h1>
      <p>Sign up to start booking</p>
    </div>
    
    <div class="form-container">
      <?php if ($msg): ?>
        <div class="message <?php echo $msg_type; ?>">
          <?php echo $msg; ?>
          <?php if ($msg_type == 'success'): ?>
            <br><a href="login.php" class="bold">Login now</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      
      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email">
        </div>
        
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
        
        <button type="submit">Create Account</button>
      </form>
      
      <p class="text-center mt-20">
        Already have an account? <a href="login.php">Login here</a>
      </p>
    </div>
  </div>
</body>
</html>