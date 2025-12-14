<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Handle delete action
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    $report_id = intval($_GET['id']);
    // Perform delete
    if ($conn->query("DELETE FROM reports WHERE report_id = $report_id")) {
        // Redirect back to the same page with a success message
        header("Location: total_reports.php?page=" . (isset($_GET['page']) ? intval($_GET['page']) : 1) . "&deleted=1");
        exit();
    } else {
        // Redirect back with error
        header("Location: total_reports.php?page=" . (isset($_GET['page']) ? intval($_GET['page']) : 1) . "&error=" . urlencode($conn->error));
        exit();
    }
}

$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? 'all';
$status = $_GET['status'] ?? 'all';
$date_filter = $_GET['date_filter'] ?? 'all';
$specific_date = $_GET['specific_date'] ?? '';

$conditions = [];
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $conditions[] = "(r.missing_p_name LIKE '%$search%' OR r.found_p_name LIKE '%$search%' OR r.report_id LIKE '%$search%' OR r.date_of_missing LIKE '%$search%' OR r.date_of_found LIKE '%$search%')";
}
if ($type !== 'all') {
    $conditions[] = ($type === 'missing') ? "r.missing_p_name != ''" : "r.found_p_name != ''";
}
if ($status !== 'all') {
    $status = $conn->real_escape_string($status);
    $conditions[] = "(r.missing_p_status = '$status' OR r.found_status = '$status')";
}
if ($date_filter === 'today') {
    $today = date('Y-m-d');
    $conditions[] = "(r.date_of_missing = '$today' OR r.date_of_found = '$today')";
} elseif ($date_filter === 'yesterday') {
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $conditions[] = "(r.date_of_missing = '$yesterday' OR r.date_of_found = '$yesterday')";
} elseif ($date_filter === 'specific' && !empty($specific_date)) {
    $date = $conn->real_escape_string($specific_date);
    $conditions[] = "(r.date_of_missing = '$date' OR r.date_of_found = '$date')";
}

$where = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

$countResult = $conn->query("SELECT COUNT(*) as total FROM reports r $where");
$totalReports = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalReports / $limit);

$query = "
    SELECT r.*, u.full_name, u.user_email, u.user_p_no 
    FROM reports r 
    JOIN users u ON r.user_id = u.user_id 
    $where 
    ORDER BY r.report_id DESC 
    LIMIT $limit OFFSET $offset
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Total Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../includes/admin_header.php'; ?>

<div class="container mt-5">
  <h2>Total Reports</h2>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Report deleted successfully.</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
      <input type="text" name="search" class="form-control" placeholder="Search name/date/report ID" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <select name="type" class="form-select">
        <option value="all" <?= $type === 'all' ? 'selected' : '' ?>>All Types</option>
        <option value="missing" <?= $type === 'missing' ? 'selected' : '' ?>>Missing</option>
        <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Found</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All Status</option>
        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
        <option value="verified" <?= $status === 'verified' ? 'selected' : '' ?>>Verified</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="date_filter" class="form-select" onchange="document.getElementById('specificDateInput').style.display = this.value === 'specific' ? 'block' : 'none';">
        <option value="all" <?= $date_filter === 'all' ? 'selected' : '' ?>>All Dates</option>
        <option value="today" <?= $date_filter === 'today' ? 'selected' : '' ?>>Today</option>
        <option value="yesterday" <?= $date_filter === 'yesterday' ? 'selected' : '' ?>>Yesterday</option>
        <option value="specific" <?= $date_filter === 'specific' ? 'selected' : '' ?>>Specific Date</option>
      </select>
    </div>
    <div class="col-md-2" id="specificDateInput" style="<?= $date_filter === 'specific' ? 'display:block;' : 'display:none;' ?>">
      <input type="date" name="specific_date" class="form-control" value="<?= htmlspecialchars($specific_date) ?>">
    </div>
    <div class="col-md-1">
      <button type="submit" class="btn btn-primary w-100">Apply</button>
    </div>
  </form>

  <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered text-center">
      <thead class="table-dark">
        <tr>
          <th>Report ID</th>
          <th>Name</th>
          <th>Type</th>
          <th>Date</th>
          <th>Status</th>
          <th>Reported By</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $today = date('Y-m-d');
        while ($row = $result->fetch_assoc()):
          $isMissing = !empty($row['missing_p_name']);
          $name = $isMissing ? $row['missing_p_name'] : $row['found_p_name'];
          $date = $isMissing ? $row['date_of_missing'] : $row['date_of_found'];
          $status = $isMissing ? $row['missing_p_status'] : $row['found_status'];
          $typeLabel = $isMissing ? "Missing" : "Found";
          $statusBadge = $status === 'verified' ? 'success' : ($status === 'pending' ? 'warning' : 'secondary');
          $isNew = ($date == $today);
        ?>
        <tr class="<?= $isNew ? 'table-info' : '' ?>">
          <td><?= htmlspecialchars($row['report_id']) ?></td>
          <td><?= htmlspecialchars($name) ?> <?= $isNew ? '<span class="badge bg-danger">New</span>' : '' ?></td>
          <td><?= $typeLabel ?></td>
          <td><?= htmlspecialchars($date) ?></td>
          <td><span class="badge bg-<?= $statusBadge ?>"><?= ucfirst($status) ?></span></td>
          <td>
            <?= htmlspecialchars($row['full_name']) ?><br>
            <?= htmlspecialchars($row['user_email']) ?><br>
            <?= htmlspecialchars($row['user_p_no']) ?>
          </td>
          <td>
            <a href="admin_view_report.php?id=<?= $row['report_id'] ?>&from=total_reports&page=<?= $page ?>" class="btn btn-info btn-sm">View</a>
            <a href="?action=delete&id=<?= $row['report_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this report?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <!-- Pagination -->
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&type=<?= $type ?>&status=<?= $status ?>&date_filter=<?= $date_filter ?>&specific_date=<?= $specific_date ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>

  <?php else: ?>
    <p>No reports found.</p>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>