<?php include 'db_connect.php'; session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - Sambandha Nepal</title>
  <style>
    body { font-family: Poppins, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 90%; max-width: 350px; }
    input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; border: 1px solid #ccc; }
    button { width: 100%; padding: 10px; background: #003366; color: white; border: none; border-radius: 8px; cursor: pointer; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Login</button>
    </form>
    <?php
    if (isset($_POST['login'])) {
      $user = $_POST['username'];
      $pass = hash('sha256', $_POST['password']);
      $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        $_SESSION['admin'] = $user;
        header("Location: admin_dashboard.php");
      } else {
        echo "<p style='color:red;'>Invalid login!</p>";
      }
    }
    ?>
  </div>
</body>
</html>
