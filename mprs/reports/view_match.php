<?php
session_start();
include '../includes/db.php';

if (!isset($_GET['missing_id']) || !isset($_GET['found_id'])) {
    echo "Invalid access.";
    exit();
}

$missing_id = intval($_GET['missing_id']);
$found_id = intval($_GET['found_id']);

// Fetch missing report and user
$missingStmt = $conn->prepare("SELECT r.*, u.full_name AS reporter_name, u.user_email, u.user_p_no 
    FROM reports r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE r.report_id = ?");
$missingStmt->bind_param("i", $missing_id);
$missingStmt->execute();
$missingResult = $missingStmt->get_result()->fetch_assoc();
$missingStmt->close();

// Fetch found report and user
$foundStmt = $conn->prepare("SELECT r.*, u.full_name AS reporter_name, u.user_email, u.user_p_no 
    FROM reports r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE r.report_id = ?");
$foundStmt->bind_param("i", $found_id);
$foundStmt->execute();
$foundResult = $foundStmt->get_result()->fetch_assoc();
$foundStmt->close();

include '../includes/header.php';
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Match Details</h2>
  <div class="row">
    <!-- Missing Report -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-lg rounded">
        <div class="card-header bg-danger text-white text-center">
          <i class="fas fa-search-location"></i> Missing Person
        </div>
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
            <?= htmlspecialchars($missingResult['reporter_name']) ?><br>
            <?= htmlspecialchars($missingResult['user_email']) ?><br>
            <?= htmlspecialchars($missingResult['user_p_no']) ?>
          </p>
          <img src="../assets/images/<?= htmlspecialchars($missingResult['missing_p_photo']) ?>" alt="Photo" class="img-fluid rounded">
        </div>
      </div>
    </div>

    <!-- Found Report -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-lg rounded">
        <div class="card-header bg-success text-white text-center">
          <i class="fas fa-check-circle"></i> Found Person
        </div>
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
            <?= htmlspecialchars($foundResult['reporter_name']) ?><br>
            <?= htmlspecialchars($foundResult['user_email']) ?><br>
            <?= htmlspecialchars($foundResult['user_p_no']) ?>
          </p>
          <img src="../assets/images/<?= htmlspecialchars($foundResult['found_p_photo']) ?>" alt="Photo" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mb-4">
    <a href="../users/profile.php" class="btn btn-secondary">Back</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
