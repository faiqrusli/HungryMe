<?php
session_start();
include 'database.php';
include 'header.php';

// Ensure the user is a restaurant owner
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'owner') {
    header('Location: login.php');
    exit();
}

$owner_id = $_SESSION['user_id'];

// Get the restaurant owned by this user
$res_query = $conn->prepare("SELECT id FROM restaurants WHERE owner_id = ?");
$res_query->bind_param("i", $owner_id);
$res_query->execute();
$res_query->bind_result($restaurant_id);
$res_query->fetch();
$res_query->close();

// Fetch all pending orders for this restaurant
$stmt = $conn->prepare("
    SELECT o.id, u.username AS customer_name, u.address, m.name AS item_name, o.quantity, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN menu_items m ON o.menu_item_id = m.id
    WHERE o.restaurant_id = ? AND o.status = 'Pending'
");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>Incoming Orders</h3>
<form method="post" action="finalize_order.php">
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Address</th>
                <th>Item</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Finalize</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <button type="submit" name="finalize_id" value="<?= $row['id'] ?>" class="btn btn-success btn-sm">Mark as Ready</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</form>

<?php include 'footer.php'; ?>
