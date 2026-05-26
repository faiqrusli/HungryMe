<?php
session_start();
include 'database.php';

// Ensure rider is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'rider') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_id = intval($_POST['delivery_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    $allowed_statuses = ['Assigned', 'Out for Delivery', 'Delivered'];

    if ($delivery_id > 0 && in_array($new_status, $allowed_statuses)) {
        // Update delivery status
        $stmt = $conn->prepare("UPDATE deliveries SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $delivery_id);
        $stmt->execute();
        $stmt->close();

        // Get the order ID for this delivery
        $stmt = $conn->prepare("SELECT order_id FROM deliveries WHERE id = ?");
        $stmt->bind_param("i", $delivery_id);
        $stmt->execute();
        $stmt->bind_result($order_id);
        $stmt->fetch();
        $stmt->close();

        // Sync status to orders table
        if ($order_id) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $new_status, $order_id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

header("Location: deliveries.php");
exit();
