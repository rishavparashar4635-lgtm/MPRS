<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['user_email']);
    $phone = trim($_POST['user_p_no']);
    $address = trim($_POST['user_address']);

    $stmt = $conn->prepare("UPDATE users SET full_name = ?, user_email = ?, user_p_no = ?, user_address = ? WHERE user_id = ?");
    $stmt->bind_param("ssssi", $fullName, $email, $phone, $address, $user_id);

    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
    } else {
        $error = "Error updating profile: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

include '../includes/header.php';
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg p-4">
        <div class="card-body">
          <h4 class="text-center text-primary mb-4">Edit Profile</h4>
          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
          <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <form method="POST">
            <input type="hidden" name="update_profile" value="1">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="user_email" class="form-control" value="<?= htmlspecialchars($user['user_email']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="user_p_no" class="form-control" value="<?= htmlspecialchars($user['user_p_no']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea name="user_address" class="form-control" required><?= htmlspecialchars($user['user_address']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">Save Changes</button>
          </form>
        </div>
      </div>
      <div class="text-center mt-3">
        <a href="profile.php" class="btn btn-light">Back to Profile</a>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
