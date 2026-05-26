<?php
session_start();
include 'database.php';
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: login.php');
    exit();
}

// Initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$success = '';
$warning = $_SESSION['cart_warning'] ?? '';
unset($_SESSION['cart_warning']);

// Add item
if (isset($_POST['add'])) {
    $item_id = (int)$_POST['add'];
    $stmt = $conn->prepare("SELECT restaurant_id FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $stmt->bind_result($restaurant_id);
    $stmt->fetch();
    $stmt->close();

    if (empty($_SESSION['cart']) || $_SESSION['cart_restaurant_id'] == $restaurant_id) {
        $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + 1;
        $_SESSION['cart_restaurant_id'] = $restaurant_id;
    } else {
        $_SESSION['cart_warning'] = "Cart can only contain items from one restaurant. Clear cart to add new item.";
        header("Location: cart.php");
        exit;
    }
}

// Remove item
if (isset($_POST['remove'])) {
    $item_id = (int)$_POST['remove'];
    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]--;
        if ($_SESSION['cart'][$item_id] <= 0) {
            unset($_SESSION['cart'][$item_id]);
        }
        if (empty($_SESSION['cart'])) {
            unset($_SESSION['cart_restaurant_id']);
        }
    }
}

// Clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    unset($_SESSION['cart_restaurant_id']);
    $success = "Cart cleared.";
}

// Place order
if (isset($_POST['place_order']) && !empty($_SESSION['cart'])) {
    $customer_id = $_SESSION['user_id'];
    $restaurant_id = $_SESSION['cart_restaurant_id'];
    $total = 0;

    foreach ($_SESSION['cart'] as $item_id => $qty) {
        $stmt = $conn->prepare("SELECT price FROM menu_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->bind_result($price);
        $stmt->fetch();
        $stmt->close();

        $total += $price * $qty;
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, restaurant_id, total_price, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("iid", $customer_id, $restaurant_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert items
    foreach ($_SESSION['cart'] as $item_id => $qty) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $order_id, $item_id, $qty);
        $stmt->execute();
    }

    $_SESSION['cart'] = [];
    unset($_SESSION['cart_restaurant_id']);
    $success = "Order placed successfully!";
}
?>

<h2>Your Cart</h2>
<?php if ($warning): ?>
    <div class="alert alert-warning"><?= $warning ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="post">
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Item</th>
                <th style="width: 180px;">Quantity</th>
                <th>Price (RM)</th>
                <th>Subtotal (RM)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        if (!empty($_SESSION['cart'])):
            foreach ($_SESSION['cart'] as $id => $qty):
                $stmt = $conn->prepare("SELECT name, price FROM menu_items WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->bind_result($name, $price);
                $stmt->fetch();
                $stmt->close();

                $subtotal = $price * $qty;
                $total += $subtotal;
        ?>
            <tr>
                <td><?= htmlspecialchars($name) ?></td>
                <td>
                    <button name="remove" value="<?= $id ?>" class="btn btn-sm btn-outline-danger">−</button>
                    <span class="mx-2"><?= $qty ?></span>
                    <button name="add" value="<?= $id ?>" class="btn btn-sm btn-outline-success">+</button>
                </td>
                <td><?= number_format($price, 2) ?></td>
                <td><?= number_format($subtotal, 2) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="table-light">
                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                <td><strong>RM<?= number_format($total, 2) ?></strong></td>
                <td></td>
            </tr>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Your cart is empty.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-between">
        <button type="submit" name="clear_cart" class="btn btn-outline-secondary">Clear Cart</button>
        <button type="submit" name="place_order" class="btn btn-primary" <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>>Place Order</button>
    </div>
</form>

<?php include 'footer.php'; ?>
