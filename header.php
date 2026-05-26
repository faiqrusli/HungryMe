<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HungryMe - Food Ordering</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-white text-dark">
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="logo.png" alt="HungryMe Logo" style="height: 60px;">
    </a>
    <div class="d-flex gap-2">
      <?php if (isset($_SESSION['user_id'])): ?>
        <?php if ($_SESSION['user_type'] === 'customer'): ?>
          <a class="btn btn-outline-primary" href="cart.php">Cart</a>
          <a class="btn btn-outline-primary" href="orders.php">My Orders</a>
          <a class="btn btn-outline-primary" href="tracking.php">Track Order</a>
        <?php elseif ($_SESSION['user_type'] === 'owner'): ?>
          <a class="btn btn-outline-primary" href="manage_menu.php">Manage Menu</a>
          <a class="btn btn-outline-primary" href="restaurant_orders.php">Incoming Orders</a>
        <?php elseif ($_SESSION['user_type'] === 'rider'): ?>
          <a class="btn btn-outline-primary" href="deliveries.php">My Deliveries</a>
          <a class="btn btn-outline-primary" href="track_jobs.php">Track Jobs</a>
        <?php elseif ($_SESSION['user_type'] === 'admin'): ?>
          <a class="btn btn-outline-primary" href="admin_dashboard.php">Admin Dashboard</a>
          <a class="btn btn-outline-primary" href="manage_users.php">Manage Users</a>
        <?php endif; ?>
        <a class="btn btn-outline-secondary" href="profile.php">Profile</a>
        <a class="btn btn-secondary" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-outline-primary" href="login.php">Login</a>
        <a class="btn btn-outline-primary" href="register.php">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mt-4">
