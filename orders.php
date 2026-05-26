<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger'>Please log in to view your orders.</div>";
    include 'footer.php';
    exit;
}

$uid = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

function displayOrderItems($conn, $order_id) {
    $items_res = $conn->prepare("SELECT m.name AS item_name, oi.quantity, m.price
FROM order_items oi
JOIN menu_items m ON oi.menu_item_id = m.id
WHERE oi.order_id = ?
");
    $items_res->bind_param("i", $order_id);
    $items_res->execute();
    $items_result = $items_res->get_result();

    echo "<ul class='list-group mb-2'>";
    $total = 0;
    while ($item = $items_result->fetch_assoc()) {
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        echo "<li class='list-group-item d-flex justify-content-between'>
                {$item['item_name']} x{$item['quantity']}
                <span>RM" . number_format($subtotal, 2) . "</span>
              </li>";
    }
    echo "</ul><p><strong>Total: RM" . number_format($total, 2) . "</strong></p>";
}

// CUSTOMER view
if ($user_type === 'customer') {
    $res = $conn->prepare("SELECT o.id AS order_id, o.status, o.created_at, r.name AS restaurant_name
                           FROM orders o
                           JOIN restaurants r ON o.restaurant_id = r.id
                           WHERE o.customer_id = ?
                           ORDER BY o.created_at DESC");
    $res->bind_param("i", $uid);
    $res->execute();
    $result = $res->get_result();

    echo "<h3>Your Orders</h3>";
    if ($result->num_rows > 0) {
        while ($order = $result->fetch_assoc()) {
            echo "<div class='card mb-3 p-3'>
                    <h5>Order #{$order['order_id']} - " . htmlspecialchars($order['restaurant_name']) . "</h5>
                    <p>Status: {$order['status']}</p>
                    <p>Date: " . date('d-m-Y H:i', strtotime($order['created_at'])) . "</p>";
            displayOrderItems($conn, $order['order_id']);
            echo "</div>";
        }
    } else {
        echo "<div class='alert alert-info'>You have no orders yet.</div>";
    }
}

include 'footer.php';
?>
