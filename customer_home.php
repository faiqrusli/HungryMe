<?php
session_start();
include 'database.php';
include 'header.php';

// Redirect if not logged in or not a customer
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: login.php');
    exit();
}

// Fetch all restaurants with images
$result = $conn->query("SELECT id, name, image FROM restaurants");
?>

<div class="container mt-4">
    <h2 class="text-primary">Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Customer') ?>!</h2>
    <p>Select a restaurant to browse their menu and place your order.</p>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <img src="uploads/restaurants/<?= htmlspecialchars($row['image']) ?>" 
                             class="card-img-top" 
                             alt="Restaurant Image" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <a href="view_menu.php?restaurant_id=<?= $row['id'] ?>" class="btn btn-outline-primary">View Menu</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No restaurants available at the moment.</div>
    <?php endif; ?>

    <div class="mt-3">
        <a class="btn btn-secondary" href="cart.php">View Cart</a>
        <a class="btn btn-outline-danger" href="logout.php">Logout</a>
    </div>
</div>

<?php include 'footer.php'; ?>
