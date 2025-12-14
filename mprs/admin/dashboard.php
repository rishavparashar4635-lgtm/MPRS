<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Dashboard counts
$totalReports = $conn->query("SELECT COUNT(*) AS count FROM reports")->fetch_assoc()['count'];
$pendingReports = $conn->query("SELECT COUNT(*) AS count FROM reports WHERE missing_p_status = 'pending' OR found_status = 'pending'")->fetch_assoc()['count'];
$confirmedMatches = $conn->query("SELECT COUNT(*) AS count FROM matches WHERE status = 'confirmed'")->fetch_assoc()['count'];
$rejectedMatches = $conn->query("SELECT COUNT(*) AS count FROM matches WHERE status = 'rejected'")->fetch_assoc()['count'];
$totalUsers = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/styles.css">
  <style>
    .dashboard-card {
      transition: 0.2s ease-in-out;
      cursor: pointer;
    }
    .dashboard-card:hover {
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      transform: translateY(-2px);
    }
    .no-underline {
      text-decoration: none;
      color: inherit;
    }
    .card-icon {
      font-size: 2rem;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<?php include '../includes/admin_header.php'; ?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Admin Dashboard</h2>

  <!-- Summary Stats -->
  <div class="row text-center mb-5">
    <div class="col-md-4 mb-3">
      <a href="total_reports.php" class="no-underline">
        <div class="card border-primary dashboard-card">
          <div class="card-body">
            <div class="card-icon text-primary"><i class="fas fa-file-alt"></i></div>
            <h5 class="card-title text-primary">Total Reports</h5>
            <p class="card-text fs-4 fw-bold"><?= $totalReports ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="verify_reports.php" class="no-underline">
        <div class="card border-warning dashboard-card">
          <div class="card-body">
            <div class="card-icon text-warning"><i class="fas fa-clock"></i></div>
            <h5 class="card-title text-warning">Pending Reports</h5>
            <p class="card-text fs-4 fw-bold"><?= $pendingReports ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="admin_possible_matches.php" class="no-underline">
        <div class="card border-success dashboard-card">
          <div class="card-body">
            <div class="card-icon text-success"><i class="fas fa-check-circle"></i></div>
            <h5 class="card-title text-success">Confirmed Matches</h5>
            <p class="card-text fs-4 fw-bold"><?= $confirmedMatches ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-6 mb-3">
      <a href="admin_possible_matches.php?status=rejected" class="no-underline">
        <div class="card border-danger dashboard-card">
          <div class="card-body">
            <div class="card-icon text-danger"><i class="fas fa-times-circle"></i></div>
            <h5 class="card-title text-danger">Rejected Matches</h5>
            <p class="card-text fs-4 fw-bold"><?= $rejectedMatches ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-6 mb-3">
      <a href="manage_users.php" class="no-underline">
        <div class="card border-secondary dashboard-card">
          <div class="card-body">
            <div class="card-icon text-secondary"><i class="fas fa-users"></i></div>
            <h5 class="card-title text-secondary">Total Users</h5>
            <p class="card-text fs-4 fw-bold"><?= $totalUsers ?></p>
          </div>
        </div>
      </a>
    </div>
  </div>

  <!-- Navigation Shortcuts -->
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <a href="verify_reports.php" class="no-underline">
        <div class="card bg-primary text-white dashboard-card">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-clipboard-check me-2"></i>Verify Reports</h5>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="manage_users.php" class="no-underline">
        <div class="card bg-secondary text-white dashboard-card">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-user-cog me-2"></i>Manage Users</h5>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="admin_possible_matches.php" class="no-underline">
        <div class="card bg-warning text-dark dashboard-card">
          <div class="card-body">
            <h5 class="card-title"><i class="fas fa-link me-2"></i>Possible Matches</h5>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
