<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name=$_POST['name'];
  $email=$_POST['email'];
  $password=password_hash($_POST['password'], PASSWORD_BCRYPT);

  $stmt=$conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $password);

  if ($stmt->execute()) {
    echo "<script>alert('Signup successful! Please login.');window.location='login.php';</script>";
  } else {
    echo "<script>alert('Signup failed!');</script>";
  }
}
?>
<link rel="stylesheet" href="style.css">

<!-- <style>
  .container {
    width: 300px;
    margin: 100px auto;
    padding: 50px;
    height: 20%;
    border: 1px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    background-color: #f9f9f9;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  </style> -->
<header>Travel Booking System - Signup</header>
<div class="container">
<form method="POST">
  <input name="name" placeholder="Full Name" required><br><br>
  <input name="email" type="email" placeholder="Email" required><br><br>
  <input name="password" type="password" placeholder="Password" required><br><br>
  <button type="submit">Sign Up</button>
</form>
</div>
