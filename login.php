<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD']=='POST') {
  $email=$_POST['email'];
  $password=$_POST['password'];

  $stmt=$conn->prepare("SELECT id, password FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->bind_result($id, $hashed);

  if ($stmt->fetch() && password_verify($password, $hashed)) {
    $_SESSION['user_id']=$id;
    header("Location: index.php");
  } else {
    echo "<script>alert('Invalid credentials');</script>";
  }
}
?>
<link rel="stylesheet" href="style.css">
<style>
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
  </style>
<header>Travel Booking System - Login</header>
<div class="container">
<form method="POST">
  <input name="email" type="email" placeholder="Email" required><br><br>
  <input name="password" type="password" placeholder="Password" required><br><br>
  <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="signup.php">Sign up here</a></p>
</div>
