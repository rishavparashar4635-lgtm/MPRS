<?php
session_start();
include '../includes/db.php';

if (!isset($_GET['token']) || empty($_GET['token'])) {
    echo "Invalid or missing token.";
    exit();
}

$token = $_GET['token'];

// For demo, token is stored in session. In production, store in DB.
if (!isset($_SESSION['reset_token']) || $_SESSION['reset_token'] !== $token) {
    echo "Invalid or expired token.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match!";
    } elseif (strlen($newPassword) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_email = ?");
        $stmt->bind_param("ss", $hashedPassword, $email);

        if ($stmt->execute()) {
            unset($_SESSION['reset_token'], $_SESSION['reset_email']);
            $success = "Password reset successfully. <a href='login.php'>Login here</a>.";
        } else {
            $error = "Failed to reset password.";
        }
        $stmt->close();
    }
}
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2>Reset Password</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Reset Password</button>
        <a href="login.php" class="btn btn-light">Cancel</a>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
