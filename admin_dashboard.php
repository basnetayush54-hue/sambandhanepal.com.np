<?php include 'db_connect.php'; session_start();
if(!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Sambandha Nepal</title>
<style>
  body { font-family: Poppins, sans-serif; background: #f8f8fa; margin: 0; }
  header { background: #003366; color: white; padding: 15px; text-align: center; }
  .container { padding: 20px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 10px; border-bottom: 1px solid #ddd; }
  th { background: #003366; color: white; }
  a.btn { background: #007bff; color: white; padding: 6px 10px; text-decoration: none; border-radius: 5px; }
  .logout { float: right; color: white; text-decoration: none; margin-right: 15px; }
</style>
</head>
<body>

<header>
  <h2>Admin Dashboard</h2>
  <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">
  <h3>📰 Manage News</h3>
  <a class="btn" href="add_news.php">+ Add News</a>
  <table>
    <tr><th>ID</th><th>Title</th><th>Date</th><th>Actions</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM news ORDER BY date DESC");
    while($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['title']}</td>
              <td>{$row['date']}</td>
              <td>
                <a class='btn' href='edit_news.php?id={$row['id']}'>Edit</a>
                <a class='btn' style='background:red;' href='delete_news.php?id={$row['id']}'>Delete</a>
              </td>
            </tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
