<?php
session_start();
include '../includes/db.php';
include '../includes/match_helper.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../users/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id             = $_SESSION['user_id'];
    $missingName         = trim($_POST['missing_name']);
    $missingAge          = $_POST['missing_age'];
    $missingGender       = $_POST['missing_gender'];
    $identificationMarks = isset($_POST['identification_marks']) 
                             ? implode(", ", $_POST['identification_marks']) 
                             : '';
    $additionalDetails   = trim($_POST['additional_details']);
    $dateOfMissing       = $_POST['date_of_missing'];
    $missingLocation     = trim($_POST['missing_location']);
    $missingHeight       = $_POST['missing_height'];

    // Handle file upload
    $photo     = $_FILES['missing_photo']['name'];
    $tmpPhoto  = $_FILES['missing_photo']['tmp_name'];
    $targetDir = __DIR__ . "/../assets/images/";
    $targetFile= $targetDir . basename($photo);

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    if (move_uploaded_file($tmpPhoto, $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO reports 
            (user_id, missing_p_name, missing_p_age, missing_p_gender, m_p_identification_marks, 
             missing_p_additional_details, missing_p_photo, date_of_missing, missing_location, 
             missing_p_height, missing_p_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

        $stmt->bind_param(
          "isssssssss",
          $user_id, $missingName, $missingAge, $missingGender,
          $identificationMarks, $additionalDetails, $photo,
          $dateOfMissing, $missingLocation, $missingHeight
        );

        if ($stmt->execute()) {
            $missing_report_id = $stmt->insert_id;

            // 🔍 Run the matching logic after successful submission
            runMatchingAlgorithm($conn, $missing_report_id, 'missing');

            // — SHOW ALERT INSTEAD OF PLAIN TEXT
            echo "<script>
                    alert('Report submitted successfully!');
                  </script>";
        } else {
            echo "<script>
                    alert('Error: " . addslashes($stmt->error) . "');
                  </script>";
        }
        $stmt->close();
    } else {
        echo "<script>
                alert('Failed to upload photo.');
              </script>";
    }
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Report Missing Person</h2>
    <div class="card shadow-lg p-4" style="background-color:rgb(192, 228, 252); border-radius: 15px;">
        <form action="" method="POST" enctype="multipart/form-data">
            <!-- Missing Person's Name -->
            <div class="mb-3">
                <label for="missing_name" class="form-label">Missing Person's Name</label>
                <input type="text" name="missing_name" id="missing_name" class="form-control" required>
            </div>

            <!-- Age -->
            <div class="mb-3">
                <label for="missing_age" class="form-label">Age</label>
                <select name="missing_age" id="missing_age" class="form-select" required>
                    <option value="">Select Age Group</option>
                    <option value="0-10">0-10</option>
                    <option value="11-20">11-20</option>
                    <option value="21-30">21-30</option>
                    <option value="31-40">31-40</option>
                    <option value="41-50">41-50</option>
                    <option value="51-60">51-60</option>
                    <option value="61-70">61-70</option>
                    <option value="More than 70">More than 70</option>
                </select>
            </div>

            <!-- Height -->
            <div class="mb-3">
                <label for="missing_height" class="form-label">Height</label>
                <select name="missing_height" id="missing_height" class="form-select" required>
                    <option value="">Select Height</option>
                    <option value="Below 4'0">Below 4'0"</option>
                    <option value="4'0 - 4'5">4'0" - 4'5"</option>
                    <option value="4'6 - 5'0">4'6" - 5'0"</option>
                    <option value="5'1 - 5'5">5'1" - 5'5"</option>
                    <option value="5'6 - 6'0">5'6" - 6'0"</option>
                    <option value="Above 6'0">Above 6'0</option>
                </select>
            </div>

            <!-- Gender -->
            <div class="mb-3">
                <label class="form-label">Gender</label><br>
                <input type="radio" name="missing_gender" value="Male" required> Male
                <input type="radio" name="missing_gender" value="Female" required> Female
                <input type="radio" name="missing_gender" value="Other" required> Other
            </div>

            <!-- Identification Marks -->
            <div class="mb-3">
                <label class="form-label">Identification Marks</label><br>
                <input type="checkbox" name="identification_marks[]" value="Black Marks (Large)"> Black Marks (Large)<br>
                <input type="checkbox" name="identification_marks[]" value="Burn Marks"> Burn Marks<br>
                <input type="checkbox" name="identification_marks[]" value="Leucoderma (white Patches)"> Leucoderma (white Patches)<br>
                <input type="checkbox" name="identification_marks[]" value="Moles (Small)"> Moles (Small)<br>
                <input type="checkbox" name="identification_marks[]" value="Scar Marks"> Scar Marks<br>
                <input type="checkbox" name="identification_marks[]" value="Tattoo"> Tattoo<br>
                <input type="checkbox" name="identification_marks[]" value="Any Other"> Any Other
            </div>

            <!-- Additional Details -->
            <div class="mb-3">
                <label for="additional_details" class="form-label">Additional Details</label>
                <textarea name="additional_details" id="additional_details" class="form-control" required></textarea>
            </div>

            <!-- Upload Photo -->
            <div class="mb-3">
                <label for="missing_photo" class="form-label">Upload Photo</label>
                <input type="file" name="missing_photo" id="missing_photo" class="form-control" required>
            </div>

            <!-- Date Missing -->
            <div class="mb-3">
                <label for="date_of_missing" class="form-label">Date of Missing</label>
                <input type="date" name="date_of_missing" id="date_of_missing" class="form-control" required>
            </div>

            <!-- Missing Location -->
            <div class="mb-3">
                <label for="missing_location" class="form-label">Missing Location</label>
                <input type="text" name="missing_location" id="missing_location" class="form-control" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-success w-100">Submit Report</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
