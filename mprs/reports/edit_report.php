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

// Fetch report
$stmt = $conn->prepare("SELECT * FROM reports WHERE report_id = ? AND user_id = ?");
$stmt->bind_param("ii", $report_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();
$stmt->close();

if (!$report) {
    echo "Report not found or permission denied.";
    exit();
}

$isMissing = !empty($report['missing_p_name']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $age = $_POST['age'];
    $height = $_POST['height'];
    $gender = $_POST['gender'];
    $marks = isset($_POST['identification_marks']) ? implode(", ", $_POST['identification_marks']) : '';
    $additional_details = trim($_POST['additional_details']);
    $location = trim($_POST['location']);
    $date = $_POST['date'];

    if ($isMissing) {
        $update = $conn->prepare("UPDATE reports SET 
            missing_p_name = ?, missing_p_age = ?, missing_p_gender = ?, missing_p_height = ?, 
            m_p_identification_marks = ?, missing_p_additional_details = ?, missing_location = ?, date_of_missing = ?
            WHERE report_id = ? AND user_id = ?");
    } else {
        $update = $conn->prepare("UPDATE reports SET 
            found_p_name = ?, found_p_age = ?, found_p_gender = ?, found_p_height = ?, 
            f_p_identification_marks = ?, found_p_additional_details = ?, found_location = ?, date_of_found = ?
            WHERE report_id = ? AND user_id = ?");
    }

    $update->bind_param("ssssssssii", $name, $age, $gender, $height, $marks, $additional_details, $location, $date, $report_id, $user_id);

    if ($update->execute()) {
        echo "<div class='alert alert-success'>Report updated!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $update->error . "</div>";
    }
    $update->close();
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2>Edit Report</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($isMissing ? $report['missing_p_name'] : $report['found_p_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <select name="age" class="form-select" required>
                <?php
                $age_groups = ["0-10", "11-20", "21-30", "31-40", "41-50", "51-60", "61-70", "More than 70"];
                $selected_age = $isMissing ? $report['missing_p_age'] : $report['found_p_age'];
                foreach ($age_groups as $group) {
                    $selected = ($selected_age == $group) ? 'selected' : '';
                    echo "<option value='$group' $selected>$group</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Height</label>
            <select name="height" class="form-select" required>
                <?php
                $height_options = ["Below 4'0", "4'0 - 4'5", "4'6 - 5'0", "5'1 - 5'5", "5'6 - 6'0", "Above 6'0"];
                $selected_height = $isMissing ? $report['missing_p_height'] : $report['found_p_height'];
                foreach ($height_options as $h) {
                    $selected = ($selected_height == $h) ? 'selected' : '';
                    echo "<option value=\"$h\" $selected>$h</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <?php
            $genders = ["Male", "Female", "Other"];
            $selected_gender = $isMissing ? $report['missing_p_gender'] : $report['found_p_gender'];
            foreach ($genders as $g) {
                $checked = ($selected_gender == $g) ? 'checked' : '';
                echo "<input type='radio' name='gender' value='$g' $checked> $g ";
            }
            ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Identification Marks</label><br>
            <?php
            $markOptions = [
                "Black Marks (Large)", "Burn Marks", "Leucoderma (white Patches)",
                "Moles (Small)", "Scar Marks", "Tattoo", "Any Other"
            ];
            $selectedMarks = explode(", ", strtolower($isMissing ? $report['m_p_identification_marks'] : $report['f_p_identification_marks']));
            foreach ($markOptions as $mark) {
                $checked = in_array(strtolower($mark), $selectedMarks) ? 'checked' : '';
                echo "<input type='checkbox' name='identification_marks[]' value=\"$mark\" $checked> $mark<br>";
            }
            ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Additional Details</label>
            <textarea name="additional_details" class="form-control" required><?= htmlspecialchars($isMissing ? $report['missing_p_additional_details'] : $report['found_p_additional_details']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><?= $isMissing ? "Missing Location" : "Found Location" ?></label>
            <input type="text" name="location" class="form-control"
                   value="<?= htmlspecialchars($isMissing ? $report['missing_location'] : $report['found_location']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date of <?= $isMissing ? "Missing" : "Found" ?></label>
            <input type="date" name="date" class="form-control"
                   value="<?= htmlspecialchars($isMissing ? $report['date_of_missing'] : $report['date_of_found']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Report</button>
        <!-- Back button added below -->
        <div class="mt-3">
          <a href="../users/profile.php" class="btn btn-secondary">Back to Profile</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
