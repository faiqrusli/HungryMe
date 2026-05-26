<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'rider') {
    header('Location: login.php');
    exit();
}

$rider_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);

    // Assign delivery record
    $conn->query("INSERT INTO deliveries (order_id, rider_id, status) VALUES ($order_id, $rider_id, 'Assigned')");

    // Update order status
    $conn->query("UPDATE orders SET status = 'Out for Delivery' WHERE id = $order_id");
}

$query = "
    SELECT o.id AS order_id, u.username AS customer_name, u.address,
           GROUP_CONCAT(m.name, ' x', oi.quantity SEPARATOR ', ') AS items,
           SUM(m.price * oi.quantity) AS total_price
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN menu_items m ON oi.menu_item_id = m.id
    JOIN users u ON o.customer_id = u.id
    WHERE o.status = 'Ready'
    GROUP BY o.id
    ORDER BY o.created_at DESC
";
$result = $conn->query($query);
?>

<h3>Available Orders for Delivery</h3>

<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Items</th>
            <th>Total (RM)</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['order_id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['items']) ?></td>
                <td><?= number_format($row['total_price'], 2) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm">Accept</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
