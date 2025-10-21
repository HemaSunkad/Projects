<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$package_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $booking_date=$_POST['booking_date'];
  $stmt=$conn->prepare("INSERT INTO bookings (user_id, package_id, booking_date) VALUES (?, ?, ?)");
  $stmt->bind_param("iis", $_SESSION['user_id'], $package_id, $booking_date);
  $stmt->execute();
  echo "<script>alert('Booking Successful!');window.location='mybookings.php';</script>";
}
?>

<link rel="stylesheet" href="style.css">
<header>Book Package</header>
<div class="container">
<form method="POST">
  <label>Select Date:</label><br>
  <input type="date" name="booking_date" required><br><br>
  <button type="submit">Confirm Booking</button>
</form>
</div>
