<?php
session_start();
include '../includes/db.php'; // Include database connection

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_photo'])) {
    $image = $_FILES['profile_photo'];

    // Validate the image
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($image['type'], $allowed_types)) {
        $upload_dir = "../assets/images/";
        $file_path = $upload_dir . basename($image['name']);
        
        // Move the uploaded file to the server
        if (move_uploaded_file($image['tmp_name'], $file_path)) {
            // Save image path to the session or database if needed
            $_SESSION['uploaded_image'] = $file_path;
            
            // Redirect to crop page (adjust URL as needed)
            header("Location: crop_image.php");
            exit();
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        $error = "Invalid file type. Please upload an image.";
    }
}

include '../includes/header.php';  // Include header
?>

<!-- File Upload Form -->
<div class="container mt-5">
    <h2 class="text-center mb-4">Upload Profile Photo</h2>
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="profile_photo" class="form-label">Choose an image</label>
            <input type="file" name="profile_photo" id="profile_photo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Upload Image</button>
    </form>
</div>

<?php include '../includes/footer.php';  // Include footer ?>
