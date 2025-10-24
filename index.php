<?php
session_start();
include 'db.php';
?>
<link rel="stylesheet" href="style.css">
<header>
  Welcome to Travel Booker
  <?php if (isset($_SESSION['user_id'])): ?>
    | <a href="mybookings.php" class="btn">My Bookings</a>
    | <a href="logout.php" class="btn">Logout</a>
  <?php else: ?>
    | <a href="login.php" class="btn">Login</a>
  <?php endif; ?>
</header>

<div class="container">
  <h2>Available Packages</h2>
  <?php
  $result=$conn->query("SELECT * FROM packages");
  while ($row=$result->fetch_assoc()) {
    echo "
    <div class='card'>
      <img src='images/{$row['image']}' alt='{$row['title']}'>
      <h3>{$row['title']}</h3>
      <p>{$row['description']}</p>
      <p><b>Price:</b> ₹{$row['price']}</p>";
      
    if (isset($_SESSION['user_id'])) {
      echo "<a href='book.php?id={$row['id']}' class='btn'>Book Now</a>";
    } else {
      echo "<a href='login.php' class='btn'>Login to Book</a>";
    }

    echo "</div>";
  }
  ?>
</div>
