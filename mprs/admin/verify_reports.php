<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Handle verify/unverify/delete actions
if (isset($_GET['action'], $_GET['id'])) {
    $report_id = intval($_GET['id']);
    if ($_GET['action'] == 'verify') {
        $conn->query("UPDATE reports SET missing_p_status = 'verified', found_status = 'verified' WHERE report_id = $report_id");
    } elseif ($_GET['action'] == 'unverify') {
        $conn->query("UPDATE reports SET missing_p_status = 'pending', found_status = 'pending' WHERE report_id = $report_id");
    } elseif ($_GET['action'] == 'delete') {
        $conn->query("DELETE FROM reports WHERE report_id = $report_id");
    }
    header("Location: verify_reports.php?tab=" . ($_GET['tab'] ?? 'pending'));
    exit();
}

// Determine which tab to show
$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'pending';

switch ($activeTab) {
    case 'verified':
        $result = $conn->query("SELECT * FROM reports WHERE missing_p_status = 'verified' OR found_status = 'verified' ORDER BY report_id DESC");
        break;
    case 'total':
        $result = $conn->query("SELECT * FROM reports ORDER BY report_id DESC");
        break;
    default:
        $result = $conn->query("SELECT * FROM reports WHERE missing_p_status = 'pending' OR found_status = 'pending' ORDER BY report_id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Reports</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<?php include '../includes/admin_header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Report Verification</h2>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $activeTab === 'pending' ? 'active' : '' ?>" href="?tab=pending">Pending Reports</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $activeTab === 'verified' ? 'active' : '' ?>" href="?tab=verified">Verified Reports</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $activeTab === 'total' ? 'active' : '' ?>" href="?tab=total">Total Reports</a>
        </li>
    </ul>

    <!-- Table -->
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Report ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): 
                $isMissing = !empty($row['missing_p_name']);
                $name = $isMissing ? $row['missing_p_name'] : $row['found_p_name'];
                $date = $isMissing ? $row['date_of_missing'] : $row['date_of_found'];
                $status = $isMissing ? $row['missing_p_status'] : $row['found_status'];
            ?>
                <tr>
                    <td><?= $row['report_id'] ?></td>
                    <td><?= htmlspecialchars($name) ?></td>
                    <td><?= htmlspecialchars($date) ?></td>
                    <td><?= htmlspecialchars($status) ?></td>
                    <td>
                        <?php if ($status == 'pending'): ?>
                            <a href="?action=verify&id=<?= $row['report_id'] ?>&tab=<?= $activeTab ?>" class="btn btn-success btn-sm">Verify</a>
                        <?php else: ?>
                            <a href="?action=unverify&id=<?= $row['report_id'] ?>&tab=<?= $activeTab ?>" class="btn btn-warning btn-sm">Unverify</a>
                        <?php endif; ?>
                        <a href="?action=delete&id=<?= $row['report_id'] ?>&tab=<?= $activeTab ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
                       
                        <a href="admin_view_report.php?id=<?= $row['report_id'] ?>" class="btn btn-info btn-sm">View</a>

                      </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No reports found.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
