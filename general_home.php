<?php
session_start();
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['user_type']) {
        case 'customer':
            header("Location: home.php");
            break;
        case 'owner':
            header("Location: owner_dashboard.php");
            break;
        case 'rider':
            header("Location: my_deliveries.php");
            break;
        default:
            session_destroy();
            header("Location: general_home.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to HungryMe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome to HungryMe Food Ordering Platform</h1>
    <p>Order your favorite food or deliver it fast!</p>
    <a href="login.php"><button>Login</button></a>
    <a href="register.php"><button>Register</button></a>
</body>
</html>
