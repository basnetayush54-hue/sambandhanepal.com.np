<?php
$host = "localhost";
$user = "root"; // or your hosting username
$pass = ""; // add password if online
$dbname = "sambandha_nepal";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>
