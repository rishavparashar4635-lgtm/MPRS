<?php
session_start();
include 'includes/db.php'; // Adjust path if needed

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $adminEmail = trim($_POST['admin_email']);
    $password = $_POST['password'];

    // Query the users table for an admin account
    $stmt = $conn->prepare("SELECT user_id, full_name, password FROM users WHERE user_email = ? AND role = 'admin'");
    $stmt->bind_param("s", $adminEmail);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $fullName, $hashedPassword);

    if ($stmt->fetch() && password_verify($password, $hashedPassword)) {
        // Set admin session variables
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $user_id;
        $_SESSION['admin_full_name'] = $fullName;
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
    body {
      background-color:rgb(56, 0, 0);
    }
    .login-container {
      background-color:rgb(90, 124, 218); /* Light Red background */
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    .login-container .form-label {
      font-weight: bold;
    }
    .login-container .btn-primary {
      width: 100%;
    }
    .login-container .alert-danger {
      margin-bottom: 20px;
    }
    .login-container .btn-light {
      margin-top: 10px;
      width: 100%;
    }
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="login-container">
                <h2>Admin Login</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Admin Email</label>
                        <input type="email" name="admin_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Login as Admin</button>
                    <a href="index.php" class="btn btn-light">Home</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Show/Hide Password Script -->
<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
    }
});
</script>

</body>
</html>
