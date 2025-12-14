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
    $action = $_GET['action'];

    if ($action === 'verify') {
        $stmt = $conn->prepare("UPDATE reports SET missing_p_status = 'verified', found_status = 'verified' WHERE report_id = ?");
    } elseif ($action === 'unverify') {
        $stmt = $conn->prepare("UPDATE reports SET missing_p_status = 'pending', found_status = 'pending' WHERE report_id = ?");
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM reports WHERE report_id = ?");
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $report_id);
        $stmt->execute();
        $stmt->close();
        header("Location: verify_reports.php");
        exit();
    }
}

if (!isset($_GET['id'])) {
    echo "No report specified.";
    exit();
}

$report_id = intval($_GET['id']);

// Fetch report with user details
$stmt = $conn->prepare("
    SELECT r.*, u.full_name, u.user_email, u.user_p_no 
    FROM reports r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE report_id = ?
");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();
$stmt->close();

if (!$report) {
    echo "Report not found.";
    exit();
}

$isMissing = !empty($report['missing_p_name']);

include '../includes/admin_header.php';
?>

<div class="container mt-5">
    <h2>Report Details</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($isMissing ? $report['missing_p_name'] : $report['found_p_name']) ?></h5>
            <p><strong>Type:</strong> <?= $isMissing ? 'Missing' : 'Found' ?></p>
            <p><strong>Age:</strong> <?= $isMissing ? $report['missing_p_age'] : $report['found_p_age'] ?></p>
            <p><strong>Gender:</strong> <?= $isMissing ? $report['missing_p_gender'] : $report['found_p_gender'] ?></p>
            <p><strong>Height:</strong> <?= $isMissing ? $report['missing_p_height'] : $report['found_p_height'] ?></p>
            <p><strong>Identification Marks:</strong> <?= $isMissing ? $report['m_p_identification_marks'] : $report['f_p_identification_marks'] ?></p>
            <p><strong>Additional Details:</strong> <?= htmlspecialchars($isMissing ? $report['missing_p_additional_details'] : $report['found_p_additional_details']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($isMissing ? $report['missing_location'] : $report['found_location']) ?></p>
            <p><strong>Date <?= $isMissing ? 'Missing' : 'Found' ?>:</strong> <?= $isMissing ? $report['date_of_missing'] : $report['date_of_found'] ?></p>
            <p><strong>Status:</strong> <?= $isMissing ? $report['missing_p_status'] : $report['found_status'] ?></p>

            <?php if (!empty($isMissing ? $report['missing_p_photo'] : $report['found_p_photo'])): ?>
                <p><strong>Photo:</strong><br>
                    <img src="../assets/images/<?= htmlspecialchars($isMissing ? $report['missing_p_photo'] : $report['found_p_photo']) ?>" alt="Photo" style="max-height: 300px;" class="img-fluid rounded">
                </p>
            <?php endif; ?>

            <hr>
            <p><strong>Reported By:</strong><br>
                <?= htmlspecialchars($report['full_name']) ?><br>
                <?= htmlspecialchars($report['user_email']) ?><br>
                <?= htmlspecialchars($report['user_p_no']) ?>
            </p>

            <div class="mt-4 d-flex gap-2">
            <a href="<?= isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'verify_reports.php' ?>" class="btn btn-secondary">Back</a>
    

                <a href="?action=verify&id=<?= $report_id ?>" class="btn btn-success">Verify</a>
                <a href="?action=unverify&id=<?= $report_id ?>" class="btn btn-warning">Unverify</a>
                <a href="?action=delete&id=<?= $report_id ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
