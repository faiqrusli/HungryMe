<?php
session_start();
include 'database.php';
include 'header.php';

// Check if user is a customer and restaurant_id is set
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer' || !isset($_GET['restaurant_id'])) {
    header("Location: login.php");
    exit();
}

$restaurant_id = (int)$_GET['restaurant_id'];

// Get restaurant name
$stmt = $conn->prepare("SELECT name FROM restaurants WHERE id = ?");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$res = $stmt->get_result();
$restaurant = $res->fetch_assoc();

if (!$restaurant) {
    echo "<div class='alert alert-danger'>Restaurant not found.</div>";
    include 'footer.php';
    exit();
}

// Fetch menu items with images
$menu_stmt = $conn->prepare("SELECT id, name, price, image FROM menu_items WHERE restaurant_id = ?");
$menu_stmt->bind_param("i", $restaurant_id);
$menu_stmt->execute();
$menu_result = $menu_stmt->get_result();

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_restaurant_id'] = null;
}

// Handle add/remove to/from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['item_id'])) {
        $item_id = (int)$_POST['item_id'];
        if ($_SESSION['cart_restaurant_id'] !== null && $_SESSION['cart_restaurant_id'] !== $restaurant_id) {
            echo "<div class='alert alert-warning'>You can only order from one restaurant at a time. Please clear your cart.</div>";
        } else {
            $_SESSION['cart_restaurant_id'] = $restaurant_id;
            $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + 1;
        }
    }
    if (isset($_POST['remove_item_id'])) {
        $remove_id = (int)$_POST['remove_item_id'];
        if (isset($_SESSION['cart'][$remove_id])) {
            $_SESSION['cart'][$remove_id]--;
            if ($_SESSION['cart'][$remove_id] <= 0) {
                unset($_SESSION['cart'][$remove_id]);
            }
            if (empty($_SESSION['cart'])) {
                $_SESSION['cart_restaurant_id'] = null;
            }
        }
    }
    header("Location: view_menu.php?restaurant_id=$restaurant_id");
    exit();
}
?>

<h3 class="mb-4">Menu - <?= htmlspecialchars($restaurant['name']) ?></h3>
<a href="customer_home.php" class="btn btn-outline-primary mb-3">← Back to Restaurants</a>
<a href="cart.php" class="btn btn-primary mb-3 float-end">🛒 View Cart</a>

<div class="row justify-content-center">
    <?php while ($item = $menu_result->fetch_assoc()) : ?>
        <?php $image = !empty($item['image']) ? $item['image'] : 'default_food.png'; ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
            <div class="card shadow-sm" style="width: 100%; max-width: 240px;">
                <div style="height: 130px; overflow: hidden; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                    <img src="uploads/menu_items/<?= htmlspecialchars($image) ?>" 
                         alt="Menu Item Image"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="card-body text-center">
                    <h6 class="card-title mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                    <p class="card-text mb-2 text-muted">RM<?= number_format($item['price'], 2) ?></p>
                    <div>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <button class="btn btn-sm btn-success">+</button>
                        </form>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="remove_item_id" value="<?= $item['id'] ?>">
                            <button class="btn btn-sm btn-danger">–</button>
                        </form>
                        <span class="badge bg-secondary ms-1">
                            <?= $_SESSION['cart'][$item['id']] ?? 0 ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
