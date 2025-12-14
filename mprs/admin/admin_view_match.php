<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Handle confirm/reject/toggle status update
if (isset($_GET['action'], $_GET['match_id'])) {
    $match_id = intval($_GET['match_id']);
    $action = $_GET['action'];

    if ($action === 'confirm') {
        $status = 'confirmed';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } elseif ($action === 'reset') {
        $status = 'pending';
    } else {
        $status = null;
    }

    if ($status !== null) {
        $stmt = $conn->prepare("UPDATE matches SET status = ? WHERE match_id = ?");
        $stmt->bind_param("si", $status, $match_id);
        $stmt->execute();
        $stmt->close();

        // Redirect without action parameter
        $redirect_url = $_SERVER['PHP_SELF'] . '?missing_id=' . $_GET['missing_id'] . '&found_id=' . $_GET['found_id'];
        header("Location: $redirect_url");
        exit();
    }
}

// Validate report access
if (!isset($_GET['missing_id']) || !isset($_GET['found_id'])) {
    echo "Invalid access.";
    exit();
}

$missing_id = intval($_GET['missing_id']);
$found_id = intval($_GET['found_id']);

// Fetch reports and reporter info
$missingStmt = $conn->prepare("SELECT r.*, u.full_name, u.user_email, u.user_p_no FROM reports r JOIN users u ON r.user_id = u.user_id WHERE report_id = ?");
$missingStmt->bind_param("i", $missing_id);
$missingStmt->execute();
$missingResult = $missingStmt->get_result()->fetch_assoc();
$missingStmt->close();

$foundStmt = $conn->prepare("SELECT r.*, u.full_name, u.user_email, u.user_p_no FROM reports r JOIN users u ON r.user_id = u.user_id WHERE report_id = ?");
$foundStmt->bind_param("i", $found_id);
$foundStmt->execute();
$foundResult = $foundStmt->get_result()->fetch_assoc();
$foundStmt->close();

// Fetch match ID and status
$matchQuery = $conn->prepare("SELECT match_id, status FROM matches WHERE missing_p_id = ? AND found_p_id = ?");
$matchQuery->bind_param("ii", $missing_id, $found_id);
$matchQuery->execute();
$matchData = $matchQuery->get_result()->fetch_assoc();
$matchQuery->close();

$match_id = $matchData['match_id'] ?? null;
$match_status = $matchData['status'] ?? 'pending';

include '../includes/admin_header.php';
?>

<div class="container mt-5">
    <h2>Match Details</h2>
    <div class="row">
        <!-- Missing Person -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">Missing Person</div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?= htmlspecialchars($missingResult['missing_p_name']) ?></p>
                    <p><strong>Age:</strong> <?= htmlspecialchars($missingResult['missing_p_age']) ?></p>
                    <p><strong>Gender:</strong> <?= htmlspecialchars($missingResult['missing_p_gender']) ?></p>
                    <p><strong>Height:</strong> <?= htmlspecialchars($missingResult['missing_p_height']) ?></p>
                    <p><strong>Identification Marks:</strong> <?= htmlspecialchars($missingResult['m_p_identification_marks']) ?></p>
                    <p><strong>Additional Details:</strong> <?= htmlspecialchars($missingResult['missing_p_additional_details']) ?></p>
                    <p><strong>Date Missing:</strong> <?= htmlspecialchars($missingResult['date_of_missing']) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($missingResult['missing_location']) ?></p>
                    <p><strong>Reported By:</strong><br>
                        <?= htmlspecialchars($missingResult['full_name']) ?><br>
                        <?= htmlspecialchars($missingResult['user_email']) ?><br>
                        <?= htmlspecialchars($missingResult['user_p_no']) ?>
                    </p>
                    <?php if (!empty($missingResult['missing_p_photo'])): ?>
                        <img src="../assets/images/<?= htmlspecialchars($missingResult['missing_p_photo']) ?>" class="img-fluid rounded" style="max-height: 300px;">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Found Person -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">Found Person</div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?= htmlspecialchars($foundResult['found_p_name']) ?></p>
                    <p><strong>Age:</strong> <?= htmlspecialchars($foundResult['found_p_age']) ?></p>
                    <p><strong>Gender:</strong> <?= htmlspecialchars($foundResult['found_p_gender']) ?></p>
                    <p><strong>Height:</strong> <?= htmlspecialchars($foundResult['found_p_height']) ?></p>
                    <p><strong>Identification Marks:</strong> <?= htmlspecialchars($foundResult['f_p_identification_marks']) ?></p>
                    <p><strong>Additional Details:</strong> <?= htmlspecialchars($foundResult['found_p_additional_details']) ?></p>
                    <p><strong>Date Found:</strong> <?= htmlspecialchars($foundResult['date_of_found']) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($foundResult['found_location']) ?></p>
                    <p><strong>Reported By:</strong><br>
                        <?= htmlspecialchars($foundResult['full_name']) ?><br>
                        <?= htmlspecialchars($foundResult['user_email']) ?><br>
                        <?= htmlspecialchars($foundResult['user_p_no']) ?>
                    </p>
                    <?php if (!empty($foundResult['found_p_photo'])): ?>
                        <img src="../assets/images/<?= htmlspecialchars($foundResult['found_p_photo']) ?>" class="img-fluid rounded" style="max-height: 300px;">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Action Buttons -->
    <div class="text-center mt-4">
        <a href="admin_possible_matches.php" class="btn btn-secondary">Back to Possible Matches</a>
        <?php if ($match_id): ?>
            <?php if ($match_status === 'pending'): ?>
                <a href="?action=confirm&match_id=<?= $match_id ?>&missing_id=<?= $missing_id ?>&found_id=<?= $found_id ?>" class="btn btn-success">Confirm</a>
                <a href="?action=reject&match_id=<?= $match_id ?>&missing_id=<?= $missing_id ?>&found_id=<?= $found_id ?>" class="btn btn-danger">Reject</a>
            <?php else: ?>
                <a href="?action=reset&match_id=<?= $match_id ?>&missing_id=<?= $missing_id ?>&found_id=<?= $found_id ?>" class="btn btn-warning">Reset</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
