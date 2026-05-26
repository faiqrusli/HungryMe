<?php
session_start();
include 'database.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, email, password, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $username, $email, $password_hash, $user_type);
        $stmt->fetch();

        if (password_verify($password_input, $password_hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['user_type'] = $user_type;

            switch ($user_type) {
                case 'customer':
                    header('Location: customer_home.php');
                    break;
                case 'owner':
                    header('Location: owner_dashboard.php');
                    break;
                case 'rider':
                    header('Location: rider_dashboard.php');
                    break;
                default:
                    header('Location: login.php');
            }
            exit();
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "No account found with that email.";
    }
}
?>

<div class="container mt-5">
    <h3 class="mb-4">Login to HungryMe</h3>
    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
        <a href="register.php" class="btn btn-link">Register instead</a>
    </form>
</div>

<?php include 'footer.php'; ?>
