<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$stmt = $conn->prepare("
  SELECT p.title, b.booking_date 
  FROM bookings b 
  JOIN packages p ON b.package_id = p.id 
  WHERE b.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>
<link rel="stylesheet" href="style.css">
<header>My Bookings</header>
<div class="container">
  <?php
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo "<div class='card'>
              <h3>{$row['title']}</h3>
              <p>Booking Date: {$row['booking_date']}</p>
            </div>";
    }
  } else {
    echo "<p>No bookings yet.</p>";
  }
  ?>
</div>
