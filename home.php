<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_type = $_SESSION['user_type'] ?? '';

switch ($user_type) {
    case 'customer':
        header("Location: customer_dashboard.php");
        break;
    case 'owner':
        header("Location: owner_dashboard.php");
        break;
    case 'rider':
        header("Location: rider_dashboard.php");
        break;
    default:
        echo "<div class='alert alert-danger'>Invalid user type</div>";
}

include 'footer.php';
?>
