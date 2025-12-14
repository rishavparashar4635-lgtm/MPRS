<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();

// Fetch user's reports
$query = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY report_id DESC");
$query->bind_param("i", $user_id);
$query->execute();
$reportsResult = $query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">User Profile</h2>

  <!-- User Details Display -->
  <div class="card shadow-lg mb-4">
    <div class="card-header bg-primary text-white text-center">
      <h4><?= htmlspecialchars($user['full_name']) ?>'s Profile</h4>
    </div>
    <div class="card-body">
      <p><strong>Email:</strong> <?= htmlspecialchars($user['user_email']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($user['user_p_no']) ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($user['user_address']) ?></p>
      <!-- Link to Edit Profile Page -->
      <div class="mt-3 text-center">
        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
      </div>
    </div>
  </div>

  <!-- User's Reports -->
  <h3>Your Reports</h3>
  <?php if ($reportsResult->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Report ID</th>
            <th>Name</th>
            <th>Type</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $reportsResult->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['report_id']) ?></td>
              <td><?= htmlspecialchars($row['missing_p_name'] ?: $row['found_p_name']) ?></td>
              <td><?= $row['missing_p_name'] ? 'Missing' : 'Found' ?></td>
              <td><?= htmlspecialchars($row['date_of_missing'] ?: $row['date_of_found']) ?></td>
              <td><?= htmlspecialchars($row['missing_p_status'] ?: $row['found_status']) ?></td>
              <td>
                <a href="../reports/view_report.php?id=<?= $row['report_id'] ?>" class="btn btn-success btn-sm">View</a>
                <a href="../reports/edit_report.php?id=<?= $row['report_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="../reports/request_delete.php?id=<?= $row['report_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p>No reports found.</p>
  <?php endif; ?>

  <!-- Matches -->
  <?php
  $matchStmt = $conn->prepare("
    SELECT * FROM matches
    WHERE missing_p_id IN (SELECT report_id FROM reports WHERE user_id = ?)
       OR found_p_id IN (SELECT report_id FROM reports WHERE user_id = ?)
    ORDER BY match_percentage DESC
  ");
  $matchStmt->bind_param("ii", $user_id, $user_id);
  $matchStmt->execute();
  $matchesResult = $matchStmt->get_result();
  ?>

  <?php if ($matchesResult->num_rows > 0): ?>
    <h3 class="mt-5">Possible Matches</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Missing ID</th>
            <th>Found ID</th>
            <th>Match %</th>
            <th>Status</th>
            <th>Matched On</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($match = $matchesResult->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($match['missing_p_id']) ?></td>
              <td><?= htmlspecialchars($match['found_p_id']) ?></td>
              <td><?= htmlspecialchars($match['match_percentage']) ?>%</td>
              <td><?= htmlspecialchars($match['status']) ?></td>
              <td><?= htmlspecialchars($match['created_at']) ?></td>
              <td>
                <a href="../reports/view_match.php?missing_id=<?= $match['missing_p_id'] ?>&found_id=<?= $match['found_p_id'] ?>" class="btn btn-info btn-sm">View</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
