<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}
?>

<?php include 'header.php'; ?>

<div class="d-flex flex-column align-items-center justify-content-center text-center" style="min-height: 80vh;">
  <img src="logo.png" alt="HungryMe Logo" style="height: 200px; max-width: 100%; object-fit: contain;">
  <h1 class="mt-4 text-warning">Welcome to HungryMe</h1>
  <p class="lead text-muted">Your favorite food delivered fast & fresh!</p>
  <div class="mt-3">
    <a href="login.php" class="btn btn-warning me-2">Login</a>
    <a href="register.php" class="btn btn-outline-warning">Register</a>
  </div>
</div>

<?php include 'footer.php'; ?>

