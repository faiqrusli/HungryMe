<?php
session_start();
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'owner') {
    header("Location: login.php");
    exit();
}
?>

<h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Restaurant Owner') ?>!</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Manage Menu</h5>
                <p class="card-text">Add, update, or remove items from your restaurant menu.</p>
                <a href="manage_menu.php" class="btn btn-primary">Go to Menu</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Incoming Orders</h5>
                <p class="card-text">View and manage current orders from customers.</p>
                <a href="restaurant_orders.php" class="btn btn-primary">View Orders</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
