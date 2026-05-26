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

<h3>Track My Jobs</h3>
<table class="table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Restaurant</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['order_id'] ?></td>
                <td><?= htmlspecialchars($row['restaurant_name']) ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['customer_address']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
