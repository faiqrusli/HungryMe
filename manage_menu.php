<?php
session_start();
include 'database.php';
include 'header.php';

// Redirect if not logged in as owner
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];

// Get restaurant ID
$res = $conn->prepare("SELECT id FROM restaurants WHERE owner_id = ?");
$res->bind_param("i", $owner_id);
$res->execute();
$res->bind_result($restaurant_id);
$res->fetch();
$res->close();

if (!$restaurant_id) {
    echo "<div class='alert alert-danger'>Restaurant not found.</div>";
    include 'footer.php';
    exit;
}

// Add new menu item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $image_filename = 'default_food.png';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = 'uploads/menu_items/';
        $filename = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image_filename = $filename;
        }
    }

    if ($name && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO menu_items (restaurant_id, name, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $restaurant_id, $name, $price, $image_filename);
        $stmt->execute();
    }
    header("Location: manage_menu.php");
    exit;
}

// Edit item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
    $edit_id = (int)$_POST['item_id'];
    $edit_name = trim($_POST['edit_name']);
    $edit_price = floatval($_POST['edit_price']);
    $current_image = $_POST['current_image'];
    $new_image_filename = $current_image;

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = 'uploads/menu_items/';
        $filename = uniqid() . '_' . basename($_FILES['edit_image']['name']);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['edit_image']['tmp_name'], $targetFile)) {
            $new_image_filename = $filename;
        }
    }

    if ($edit_name && $edit_price > 0) {
        $stmt = $conn->prepare("UPDATE menu_items SET name = ?, price = ?, image = ? WHERE id = ? AND restaurant_id = ?");
        $stmt->bind_param("sdsii", $edit_name, $edit_price, $new_image_filename, $edit_id, $restaurant_id);
        $stmt->execute();
    }
    header("Location: manage_menu.php");
    exit;
}

// Delete item
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?");
    $stmt->bind_param("ii", $delete_id, $restaurant_id);
    $stmt->execute();
    header("Location: manage_menu.php");
    exit;
}

// Fetch menu items
$stmt = $conn->prepare("SELECT id, name, price, image FROM menu_items WHERE restaurant_id = ?");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$items = $stmt->get_result();
?>

<h3 class="mb-4">Manage Menu</h3>

<!-- Add New Item Form -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Add New Menu Item</h5>
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="name" class="form-control" placeholder="Item Name" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="Price (RM)" required>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" name="add_item" class="btn btn-success w-100">Add Item</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Items -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Current Menu Items</h5>
        <?php if ($items->num_rows > 0): ?>
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Item Name</th>
                        <th>Price (RM)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td style="width: 100px;">
                                <img src="uploads/menu_items/<?= htmlspecialchars($item['image']) ?>"
                                     alt="Item Image"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= number_format($item['price'], 2) ?></td>
                            <td>
                                <a href="?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>

                                <!-- Edit form inline -->
                                <form method="post" enctype="multipart/form-data" class="mt-2">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($item['image']) ?>">
                                    <div class="mb-2">
                                        <input type="text" name="edit_name" value="<?= htmlspecialchars($item['name']) ?>" class="form-control form-control-sm mb-1" required>
                                        <input type="number" step="0.01" name="edit_price" value="<?= $item['price'] ?>" class="form-control form-control-sm mb-1" required>
                                        <input type="file" name="edit_image" accept="image/*" class="form-control form-control-sm mb-1">
                                        <button type="submit" name="edit_item" class="btn btn-primary btn-sm">Update</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">No menu items yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
