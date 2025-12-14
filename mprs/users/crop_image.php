<?php
session_start();
if (!isset($_SESSION['uploaded_image'])) {
    header("Location: upload_image.php");
    exit();
}

$image_path = $_SESSION['uploaded_image'];  // The uploaded image path
include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Crop Your Profile Photo</h2>

    <div class="row">
        <div class="col-md-6 offset-md-3">
            <img id="profile-image" src="<?php echo $image_path; ?>" alt="Profile Photo" class="img-fluid">
        </div>
    </div>

    <div class="text-center mt-4">
        <button id="save-cropped" class="btn btn-success">Save Cropped Image</button>
    </div>
</div>

<!-- Include Cropper.js -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script>
    var image = document.getElementById('profile-image');
    var cropper = new Cropper(image, {
        aspectRatio: 1,  // Make it a square
        viewMode: 1,
        minContainerWidth: 200,
        minContainerHeight: 200,
    });

    document.getElementById('save-cropped').addEventListener('click', function() {
        var canvas = cropper.getCroppedCanvas();
        canvas.toBlob(function(blob) {
            var formData = new FormData();
            formData.append('cropped_image', blob);

            // Send the cropped image to the server
            fetch('save_cropped_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert('Image saved successfully!');
                // Redirect or update the UI as needed
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
