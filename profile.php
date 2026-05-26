<?php
session_start();
include 'database.php';
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-warning'>Please log in to access your profile.</div>";
    include 'footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];
$message = '';

// Fetch user info
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

// Set defaults for restaurant owner
$restaurant_id = null;
$restaurant_image = 'default_restaurant.png';

if ($user_type === 'owner') {
    // Fetch restaurant info
    $stmt = $conn->prepare("SELECT id, image FROM restaurants WHERE owner_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $restaurant_id = $row['id'];
        $restaurant_image = $row['image'] ?? $restaurant_image;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_password = trim($_POST['password']);

    if (!empty($new_username) && !empty($new_email)) {
        // Check for email uniqueness
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $new_email, $user_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email is already used by another account.";
        } else {
            // Update user
            if (!empty($new_password)) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
                $stmt->bind_param("sssi", $new_username, $new_email, $hashed, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $new_username, $new_email, $user_id);
            }
            $stmt->execute();

            $_SESSION['name'] = $new_username;
            $user['username'] = $new_username;
            $user['email'] = $new_email;
            $message = "Profile updated successfully!";
        }

        // Restaurant owner: handle restaurant image
        if ($user_type === 'owner' && $restaurant_id) {
            $restaurant_image_filename = $restaurant_image;
            if (isset($_FILES['restaurant_image']) && $_FILES['restaurant_image']['error'] === UPLOAD_ERR_OK) {
                $targetDir = 'uploads/restaurants/';
                $filename = uniqid() . '_' . basename($_FILES['restaurant_image']['name']);
                $targetFile = $targetDir . $filename;

                if (move_uploaded_file($_FILES['restaurant_image']['tmp_name'], $targetFile)) {
                    $restaurant_image_filename = $filename;
                    $update_restaurant = $conn->prepare("UPDATE restaurants SET image = ? WHERE id = ?");
                    $update_restaurant->bind_param("si", $restaurant_image_filename, $restaurant_id);
                    $update_restaurant->execute();
                    $restaurant_image = $restaurant_image_filename;
                }
            }
        }
    } else {
        $message = "Please fill out all required fields.";
    }
}
?>

<h3>Edit Profile</h3>

<?php if ($message): ?>
  <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>New Password <small>(Leave blank to keep current)</small></label>
        <input type="password" name="password" class="form-control">
    </div>

    <?php if ($user_type === 'owner' && $restaurant_id): ?>
        <div class="mb-3">
            <label>Current Restaurant Image:</label><br>
            <img src="uploads/restaurants/<?= htmlspecialchars($restaurant_image) ?>" alt="Restaurant" style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
        </div>

        <div class="mb-3">
            <label>Change Restaurant Image:</label>
            <input type="file" name="restaurant_image" accept="image/*" class="form-control">
        </div>
    <?php endif; ?>

    <button class="btn btn-warning">Update</button>
</form>

<?php include 'footer.php'; ?>
