<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cropped_image'])) {
    $croppedImage = $_FILES['cropped_image'];

    // Specify the location to save the cropped image
    $uploadDir = '../assets/images/cropped/';
    $filePath = $uploadDir . uniqid('profile_', true) . '.jpg';

    // Move the cropped image
    if (move_uploaded_file($croppedImage['tmp_name'], $filePath)) {
        // Optionally update the user's profile with the new image
        $userId = $_SESSION['user_id']; // Assuming user_id is stored in session
        $stmt = $conn->prepare("UPDATE users SET profile_photo = ? WHERE user_id = ?");
        $stmt->bind_param("si", $filePath, $userId);
        $stmt->execute();
        $stmt->close();

        echo 'Profile image updated successfully!';
    } else {
        echo 'Failed to save cropped image.';
    }
}
?>
