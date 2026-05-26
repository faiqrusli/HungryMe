<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['user_id'];

$query = "
    SELECT o.id AS order_id, o.total_price, o.status, o.created_at, r.name AS restaurant_name
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    WHERE o.customer_id = ?
    ORDER BY o.created_at DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
</head>
<body>
    <h2>My Order History</h2>
    <a href="home.php">← Back to Home</a><br><br>

    <?php if ($result->num_rows === 0): ?>
        <p>You haven't placed any orders yet.</p>
    <?php else: ?>
        <?php while ($order = $result->fetch_assoc()): ?>
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
                <strong>Restaurant:</strong> <?= htmlspecialchars($order['restaurant_name']) ?><br>
                <strong>Order ID:</strong> <?= $order['order_id'] ?><br>
                <strong>Date:</strong> <?= $order['created_at'] ?><br>
                <strong>Status:</strong> <?= $order['status'] ?><br>
                <strong>Total:</strong> RM<?= number_format($order['total_price'], 2) ?><br><br>

                <strong>Items:</strong>
                <ul>
                    <?php
                    $items_stmt = $conn->prepare("
                        SELECT mi.name, oi.quantity
                        FROM order_items oi
                        JOIN menu_items mi ON oi.item_id = mi.id
                        WHERE oi.order_id = ?
                    ");
                    $items_stmt->bind_param("i", $order['order_id']);
                    $items_stmt->execute();
                    $items_result = $items_stmt->get_result();
                    while ($item = $items_result->fetch_assoc()):
                    ?>
                        <li><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</body>
</html>
