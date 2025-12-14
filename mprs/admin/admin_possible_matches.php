<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Handle status update
if (isset($_GET['action'], $_GET['match_id'])) {
    $match_id = intval($_GET['match_id']);
    $action = $_GET['action'];

    if ($action === 'confirm') $status = 'confirmed';
    elseif ($action === 'reject') $status = 'rejected';
    elseif ($action === 'reset') $status = 'pending';

    $stmt = $conn->prepare("UPDATE matches SET status = ? WHERE match_id = ?");
    $stmt->bind_param("si", $status, $match_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_possible_matches.php");
    exit();
}

// Filters
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? 'all';
$date_filter = $_GET['date_filter'] ?? 'all';
$specific_date = $_GET['specific_date'] ?? '';
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$conditions = [];
if (!empty($search)) {
    $escaped = $conn->real_escape_string($search);
    $conditions[] = "(r1.missing_p_name LIKE '%$escaped%' OR r2.found_p_name LIKE '%$escaped%' OR m.match_id LIKE '%$escaped%')";
}
if ($status !== 'all') {
    $conditions[] = "m.status = '$status'";
}
if ($date_filter === 'today') {
    $today = date('Y-m-d');
    $conditions[] = "DATE(m.created_at) = '$today'";
} elseif ($date_filter === 'yesterday') {
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $conditions[] = "DATE(m.created_at) = '$yesterday'";
} elseif ($date_filter === 'specific' && !empty($specific_date)) {
    $date = $conn->real_escape_string($specific_date);
    $conditions[] = "DATE(m.created_at) = '$date'";
}
$where = count($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

// Count
$totalRows = $conn->query("SELECT COUNT(*) AS count FROM matches m
    LEFT JOIN reports r1 ON m.missing_p_id = r1.report_id
    LEFT JOIN reports r2 ON m.found_p_id = r2.report_id
    $where")->fetch_assoc()['count'];
$totalPages = ceil($totalRows / $limit);

// Fetch Matches
$query = $conn->query("SELECT m.*, r1.missing_p_name, r2.found_p_name 
    FROM matches m
    LEFT JOIN reports r1 ON m.missing_p_id = r1.report_id
    LEFT JOIN reports r2 ON m.found_p_id = r2.report_id
    $where
    ORDER BY m.created_at DESC
    LIMIT $limit OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Possible Matches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .badge-pending { background-color: orange; }
    .badge-confirmed { background-color: green; }
    .badge-rejected { background-color: red; }
    .highlight-today { background-color: #f0fff4 !important; }
  </style>
</head>
<body>
<?php include '../includes/admin_header.php'; ?>

<div class="container mt-5">
    <h2>All Possible Matches</h2>

    <?php if (isset($_SESSION['notification_status'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= $_SESSION['notification_status'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['notification_status']); ?>
    <?php endif; ?>

    <!-- Filters -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search by Match ID/Name" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All Status</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="confirmed" <?= $status === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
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
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">Apply Filters</button>
        </div>
    </form>

    <!-- Table -->
    <?php if ($query->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Match ID</th>
                        <th>Missing Name</th>
                        <th>Found Name</th>
                        <th>Match %</th>
                        <th>Status</th>
                        <th>Matched On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $query->fetch_assoc()):
                    $today = date('Y-m-d');
                    $isToday = (date('Y-m-d', strtotime($row['created_at'])) == $today);
                ?>
                    <tr class="<?= $isToday ? 'highlight-today' : '' ?>">
                        <td><?= $row['match_id'] ?></td>
                        <td><?= htmlspecialchars($row['missing_p_name']) ?></td>
                        <td><?= htmlspecialchars($row['found_p_name']) ?></td>
                        <td><?= htmlspecialchars($row['match_percentage']) ?>%</td>
                        <td>
                            <span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                        </td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="admin_view_match.php?missing_id=<?= $row['missing_p_id'] ?>&found_id=<?= $row['found_p_id'] ?>" class="btn btn-info btn-sm">View</a>
                            <a href="send_notification.php?match_id=<?= $row['match_id'] ?>" class="btn btn-secondary btn-sm">Notify</a>
                            <?php if ($row['status'] === 'pending'): ?>
                                <a href="?action=confirm&match_id=<?= $row['match_id'] ?>" class="btn btn-success btn-sm">Confirm</a>
                                <a href="?action=reject&match_id=<?= $row['match_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                            <?php else: ?>
                                <a href="?action=reset&match_id=<?= $row['match_id'] ?>" class="btn btn-warning btn-sm">Reset</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= $status ?>&date_filter=<?= $date_filter ?>&specific_date=<?= $specific_date ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

    <?php else: ?>
        <p>No match records found.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
