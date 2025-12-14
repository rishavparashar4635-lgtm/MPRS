<?php 
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userEmail = trim($_POST['user_email']);
    $password  = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT user_id, full_name, password FROM users WHERE user_email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows === 0) {
        $error = "Email ID not found.";
    } else {
        $stmt->bind_result($user_id, $fullName, $hashedPassword);
        $stmt->fetch();
        
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id']   = $user_id;
            $_SESSION['full_name'] = $fullName;
            
            $redirectUrl = $_GET['redirect_to'] ?? '../index.php';
            echo "<script>
                    alert('Login successful!');
                    window.location.href = '$redirectUrl';
                  </script>";
            exit();
        } else {
            $error = "Password is wrong.";
        }
    }
    
    $stmt->close();
}

include '../includes/header.php';
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-lg rounded" style="background-color: #e6f2ff;"> <!-- Light blue background -->
        <div class="card-header bg-primary text-white text-center">
          <h3>Login</h3>
        </div>
        <div class="card-body">
          <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input
                type="email"
                name="user_email"
                class="form-control"
                placeholder="Enter your email"
                required
              >
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control"
                  placeholder="Enter your password"
                  required
                >
                <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                  <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
              </div>
              <div class="mt-2">
                <a href="../users/forgot_password.php" class="text-decoration-none">Forgot Password?</a>
              </div>
            </div>
            
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </div>
            
            <div class="text-center mt-3">
              <p>Don't have an account? <a href="../users/register.php" class="text-decoration-none">Register here</a></p>
            </div>
            <div class="text-center">
              <a href="/missing_persons_system/admin_login.php" class="btn btn-danger btn-sm">Admin Login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Password Toggle Script -->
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

<?php include '../includes/footer.php'; ?>
