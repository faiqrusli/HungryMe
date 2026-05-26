<?php
session_start();
include 'database.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $user_type = $_POST['user_type'];

    $address = !empty($_POST['address']) ? trim($_POST['address']) : null;
    $restaurant_name = !empty($_POST['restaurant_name']) ? trim($_POST['restaurant_name']) : null;

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "Email already used.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, user_type, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $email, $password, $user_type, $address);
        $stmt->execute();
        $user_id = $stmt->insert_id;

        if ($user_type === 'owner' && $restaurant_name) {
            $stmt = $conn->prepare("INSERT INTO restaurants (name, owner_id) VALUES (?, ?)");
            $stmt->bind_param("si", $restaurant_name, $user_id);
            $stmt->execute();
        }

        $message = "Account created successfully! Please login.";
    }
}
?>

<div class="container mt-5">
    <h3 class="mb-4">Register an Account</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Account Type</label>
            <select name="user_type" id="user_type" class="form-select" onchange="toggleFields()" required>
                <option value="customer">Customer</option>
                <option value="owner">Restaurant Owner</option>
                <option value="rider">Delivery Rider</option>
            </select>
        </div>
        <div class="mb-3" id="address_field">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control">
        </div>
        <div class="mb-3" id="restaurant_field" style="display:none;">
            <label class="form-label">Restaurant Name</label>
            <input type="text" name="restaurant_name" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Register</button>
        <a href="login.php" class="btn btn-link">Already have an account? Login</a>
    </form>
</div>

<script>
function toggleFields() {
    const type = document.getElementById('user_type').value;
    document.getElementById('address_field').style.display = (type !== 'rider') ? 'block' : 'none';
    document.getElementById('restaurant_field').style.display = (type === 'owner') ? 'block' : 'none';
}
document.addEventListener("DOMContentLoaded", toggleFields);
</script>

<?php include 'footer.php'; ?>
