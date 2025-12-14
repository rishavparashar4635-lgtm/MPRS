<?php
include '../includes/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName    = trim($_POST['full_name']);
    $userPhone   = trim($_POST['user_p_no']);
    $userEmail   = trim($_POST['user_email']);
    $userAddress = trim($_POST['user_address']);
    $passwordRaw = $_POST['password'];

    // Server-side validation
    if (!preg_match('/^[A-Za-z][A-Za-z _-]{5,31}$/', $fullName)) {
        $error = "Full Name must be 6–32 chars, start with a letter, and contain only letters, spaces, underscores or hyphens.";
    }
    elseif (!preg_match('/^\d{10}$/', $userPhone)) {
        $error = "Phone number must be exactly 10 digits.";
    }
    elseif (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $passwordRaw)) {
        $error = "Password must be 8+ chars with at least 1 lowercase, 1 uppercase and 1 digit.";
    }
    else {
        // Check email uniqueness
        $check = $conn->prepare("SELECT user_id FROM users WHERE user_email = ?");
        $check->bind_param("s", $userEmail);
        $check->execute();
        $res = $check->get_result();
        if ($res->num_rows) {
            $error = "This email is already registered.";
        } else {
            $password = password_hash($passwordRaw, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("
              INSERT INTO users
                (full_name, user_email, user_p_no, user_address, password)
              VALUES (?,?,?,?,?)
            ");
            $stmt->bind_param("sssss", $fullName, $userEmail, $userPhone, $userAddress, $password);
            if ($stmt->execute()) {
                echo "<script>
                        alert('Registration successful!');
                        window.location.href='login.php';
                      </script>";
                exit();
            } else {
                $error = "Registration failed: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}

include '../includes/header.php';
?>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Custom style for register box background -->
<style>
  .bg-light-blue {
    background-color:rgb(151, 185, 235) !important;
  }
</style>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-lg rounded p-4 bg-light-blue">
        <div class="card-body">
          <h3 class="text-center text-primary mb-4">Register</h3>

          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST" onsubmit="return validateForm()">
            <!-- Full Name -->
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input
                type="text"
                name="full_name"
                id="full_name"
                class="form-control"
                required
                maxlength="32"
                oninput="this.value = this.value.replace(/[^A-Za-z _-]/g,'')"
                placeholder="6–32 chars, start with a letter"
              >
            </div>

            <!-- Phone -->
            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input
                type="text"
                name="user_p_no"
                id="user_p_no"
                class="form-control"
                required
                maxlength="10"
                oninput="this.value = this.value.replace(/[^0-9]/g,'')"
                placeholder="10 digits only"
              >
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input
                type="email"
                name="user_email"
                id="user_email"
                class="form-control"
                required
              >
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea
                name="user_address"
                class="form-control"
                required
              ></textarea>
            </div>

            <!-- Password with toggle icon -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control"
                  required
                >
                <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                  <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
              Register
            </button>

            <div class="mt-3 text-center">
              <a href="login.php" class="text-muted">
                Already have an account? Login
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function validateForm() {
  const name     = document.getElementById('full_name').value.trim();
  const phone    = document.getElementById('user_p_no').value.trim();
  const email    = document.getElementById('user_email').value.trim();
  const password = document.getElementById('password').value;

  const nameRe     = /^[A-Za-z][A-Za-z _-]{5,31}$/;
  const phoneRe    = /^\d{10}$/;
  const emailRe    = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[A-Za-z]{2,}$/;
  const passwordRe = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

  if (!nameRe.test(name)) {
    alert("Full Name must be 6–32 chars, start with a letter, and contain only letters, spaces, underscores or hyphens.");
    return false;
  }
  if (!phoneRe.test(phone)) {
    alert("Phone number must be exactly 10 digits.");
    return false;
  }
  if (!emailRe.test(email)) {
    alert("Please enter a valid email address.");
    return false;
  }
  if (!passwordRe.test(password)) {
    alert("Password must be 8+ chars, with at least one lowercase, uppercase and digit.");
    return false;
  }
  return true;
}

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
