<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'rider') {
    header('Location: login.php');
    exit();
}

$rider_id = $_SESSION['user_id'];

$query = "
SELECT d.id AS delivery_id, o.id AS order_id, r.name AS restaurant_name,
       u.username AS customer_name, u.address AS customer_address,
       o.created_at, d.status
FROM deliveries d
JOIN orders o ON d.order_id = o.id
JOIN restaurants r ON o.restaurant_id = r.id
JOIN users u ON o.customer_id = u.id
WHERE d.rider_id = ?
ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $rider_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>My Deliveries</h3>

<?php if ($result->num_rows > 0): ?>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>Order ID</th>
            <th>Restaurant</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Status</th>
            <th>Order Time</th>
            <th>Update Status</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
            <td><?= htmlspecialchars($row['restaurant_name']) ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['customer_address']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
            <td>
                <form method="POST" action="update_delivery_status.php" class="d-flex gap-2">
                    <input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
                    <select name="status" class="form-select form-select-sm">
                        <option value="Assigned" <?= $row['status'] === 'Assigned' ? 'selected' : '' ?>>Assigned</option>
                        <option value="Out for Delivery" <?= $row['status'] === 'Out for Delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                        <option value="Delivered" <?= $row['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-info">No deliveries assigned yet.</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
