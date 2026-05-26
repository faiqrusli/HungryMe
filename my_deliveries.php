<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'rider') {
    header('Location: login.php');
    exit();
}

$rider_id = $_SESSION['user_id'];

// Handle delivery update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delivery_id'])) {
    $delivery_id = intval($_POST['delivery_id']);
    $stmt = $conn->prepare("UPDATE deliveries SET status = 'Delivered' WHERE id = ? AND rider_id = ?");
    $stmt->bind_param("ii", $delivery_id, $rider_id);
    $stmt->execute();
    $stmt->close();
    header("Location: my_deliveries.php");
    exit();
}

// Fetch deliveries assigned to the rider
$query = "
    SELECT d.id AS delivery_id, d.status, o.id AS order_id, o.total_price, o.address, o.created_at, u.username
    FROM deliveries d
    JOIN orders o ON d.order_id = o.id
    JOIN users u ON o.user_id = u.id
    WHERE d.rider_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $rider_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Deliveries</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>My Deliveries</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Total Price (RM)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['order_id']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td><?= number_format($row['total_price'], 2) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <?php if ($row['status'] !== 'Delivered'): ?>
                                <form method="post">
                                    <input type="hidden" name="delivery_id" value="<?= $row['delivery_id'] ?>">
                                    <button type="submit">Mark as Delivered</button>
                                </form>
                            <?php else: ?>
                                Delivered
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No deliveries assigned.</p>
    <?php endif; ?>
</body>
</html>
