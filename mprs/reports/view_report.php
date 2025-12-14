<?php
session_start();
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo "No report specified.";
    exit();
}

$report_id = intval($_GET['id']);

// Fetch report with user info
$stmt = $conn->prepare("SELECT r.*, u.full_name, u.user_email, u.user_p_no FROM reports r JOIN users u ON r.user_id = u.user_id WHERE r.report_id = ?");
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
include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Report Details</h2>
    
    <div class="card shadow-lg rounded">
        <div class="card-header bg-primary text-white text-center">
            <h5><?= htmlspecialchars($isMissing ? $report['missing_p_name'] : $report['found_p_name']) ?></h5>
        </div>
        <div class="card-body">
            <!-- Report Information -->
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Type:</strong> <?= $isMissing ? 'Missing' : 'Found' ?></p>
                    <p><strong>Age:</strong> <?= $isMissing ? $report['missing_p_age'] : $report['found_p_age'] ?></p>
                    <p><strong>Gender:</strong> <?= $isMissing ? $report['missing_p_gender'] : $report['found_p_gender'] ?></p>
                    <p><strong>Height:</strong> <?= $isMissing ? $report['missing_p_height'] : $report['found_p_height'] ?></p>
                    <p><strong>Identification Marks:</strong> <?= $isMissing ? $report['m_p_identification_marks'] : $report['f_p_identification_marks'] ?></p>
                    <p><strong>Additional Details:</strong> <?= htmlspecialchars($isMissing ? $report['missing_p_additional_details'] : $report['found_p_additional_details']) ?></p>
                    <p><strong><?= $isMissing ? 'Missing Location:' : 'Found Location:' ?></strong> <?= htmlspecialchars($isMissing ? $report['missing_location'] : $report['found_location']) ?></p>
                    <p><strong>Date <?= $isMissing ? 'Missing' : 'Found' ?>:</strong> <?= $isMissing ? $report['date_of_missing'] : $report['date_of_found'] ?></p>
                    <p><strong>Status:</strong> <?= $isMissing ? $report['missing_p_status'] : $report['found_status'] ?></p>
                </div>

                <div class="col-md-6">
                    <?php if (!empty($isMissing ? $report['missing_p_photo'] : $report['found_p_photo'])): ?>
                        <p><strong>Photo:</strong></p>
                        <img src="../assets/images/<?= htmlspecialchars($isMissing ? $report['missing_p_photo'] : $report['found_p_photo']) ?>" alt="Report Photo" class="img-fluid rounded shadow-sm" style="max-width: 100%; height: auto;">
                    <?php endif; ?>
                </div>
            </div>

            <hr>

            <!-- User Information -->
            <h5>User Information</h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> <?= htmlspecialchars($report['full_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($report['user_email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($report['user_p_no']) ?></p>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-center">
                <?php if (isset($_GET['referrer'])): ?>
                    <a href="<?= htmlspecialchars($_GET['referrer']) ?>" class="btn btn-secondary mt-3 px-4 py-2">Back</a>
                <?php else: ?>
                    <a href="../users/profile.php" class="btn btn-secondary mt-3 px-4 py-2">Back</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
