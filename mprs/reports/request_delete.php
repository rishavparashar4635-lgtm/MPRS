<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No report specified.";
    exit();
}

$report_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch the report to get image name
$stmt = $conn->prepare("SELECT missing_p_photo, found_p_photo FROM reports WHERE report_id = ? AND user_id = ?");
$stmt->bind_param("ii", $report_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();
$stmt->close();

if (!$report) {
    echo "Report not found or permission denied.";
    exit();
}

// Delete associated image
$image = $report['missing_p_photo'] ?: $report['found_p_photo'];
$imagePath = __DIR__ . '/../assets/images/' . $image;
if (!empty($image) && file_exists($imagePath)) {
    unlink($imagePath);
}

// Delete report from database
$delete = $conn->prepare("DELETE FROM reports WHERE report_id = ? AND user_id = ?");
$delete->bind_param("ii", $report_id, $user_id);
$success = $delete->execute();
$delete->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta http-equiv="refresh" content="3;url=../users/profile.php">
</head>
<body>
    <div class="container mt-5">
        <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> Report and image deleted successfully.<br>
                Redirecting to <a href="../users/profile.php" class="alert-link">profile</a>...
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <strong>Error!</strong> Something went wrong while deleting the report.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
