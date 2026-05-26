<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
?>

<h3>Track Your Orders</h3>

<form method="get" class="mb-4">
    <div class="form-group">
        <label for="order_id">Enter Order ID to Track:</label>
        <input type="number" name="order_id" id="order_id" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary mt-2">Track Order</button>
</form>

<?php
if (isset($_GET['order_id'])) {
    $order_id = (int) $_GET['order_id'];

    $stmt = $conn->prepare("SELECT o.id, o.status, o.created_at, r.name AS restaurant_name
                            FROM orders o
                            JOIN restaurants r ON o.restaurant_id = r.id
                            WHERE o.id = ? AND o.customer_id = ?");
    $stmt->bind_param("ii", $order_id, $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $order = $result->fetch_assoc();
        echo "<div class='card p-3 mb-4'>
                <h5>Restaurant: " . htmlspecialchars($order['restaurant_name']) . "</h5>
                <p>Status: <strong>" . htmlspecialchars($order['status']) . "</strong></p>
                <p>Date: " . date('d M Y, h:i A', strtotime($order['created_at'])) . "</p>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Order not found or access denied.</div>";
    }
}

include 'footer.php';
?>
