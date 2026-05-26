<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'rider') {
    header("Location: login.php");
    exit();
}
include 'header.php';
?>

<div class="container mt-4">
    <div class="text-center">
        <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Rider') ?>!</h2>
        <p class="lead">Manage your deliveries and track your tasks efficiently.</p>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="deliveries.php" class="btn btn-outline-primary btn-lg">My Deliveries</a>
            <a href="rider_orders.php" class="btn btn-outline-secondary btn-lg">Available Orders</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
