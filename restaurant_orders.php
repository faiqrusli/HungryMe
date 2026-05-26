<?php
session_start();
include 'database.php';
include 'header.php';

// Redirect if not a restaurant owner
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'owner') {
    header('Location: login.php');
    exit();
}

$owner_id = $_SESSION['user_id'];

// Handle finalize form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);

    // Update order status to 'Ready'
    $stmt = $conn->prepare("UPDATE orders SET status = 'Ready' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();

    // Insert delivery record
    $stmt = $conn->prepare("INSERT INTO deliveries (order_id, status) VALUES (?, 'Assigned')");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();

    echo "<div class='alert alert-success'>Order #$order_id has been finalized and assigned for delivery.</div>";
}

// Fetch orders for the owner's restaurant(s)
$query = "
    SELECT o.id AS order_id, o.status, o.created_at,
           u.username AS customer_name, u.address AS customer_address,
           m.name AS item_name, oi.quantity,
           r.name AS restaurant_name
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN menu_items m ON oi.menu_item_id = m.id
    JOIN users u ON o.customer_id = u.id
    JOIN restaurants r ON o.restaurant_id = r.id
    WHERE r.owner_id = ? AND o.status = 'Pending'
    ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>Incoming Orders</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Restaurant</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Status</th>
            <th>Ordered At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['restaurant_name']) ?></td>
            <td><?= htmlspecialchars($row['item_name']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['customer_address']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                    <button type="submit" class="btn btn-success btn-sm">Finalize</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
