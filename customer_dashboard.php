<?php
session_start();
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: login.php");
    exit();
}
?>

<h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Customer') ?>!</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Browse Restaurants</h5>
                <p class="card-text">Order your favorite meals from your preferred restaurants.</p>
                <a href="customer_home.php" class="btn btn-primary">View Restaurants</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">My Orders</h5>
                <p class="card-text">Track your past and ongoing food orders.</p>
                <a href="orders.php" class="btn btn-primary">View Orders</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Track Order</h5>
                <p class="card-text">Track the status of a specific order by ID.</p>
                <a href="tracking.php" class="btn btn-primary">Track Order</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
