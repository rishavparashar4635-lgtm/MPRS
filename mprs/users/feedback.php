<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if ($rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $rating, $comment);
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Thank you for your feedback!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Something went wrong. Please try again later.</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>Please select a rating between 1 and 5.</div>";
    }
}

// Fetch feedbacks
$feedbacks = [];
$feedback_stmt = $conn->query("SELECT f.rating, f.comment, u.full_name 
                               FROM feedback f 
                               JOIN users u ON f.user_id = u.user_id 
                               ORDER BY f.id DESC LIMIT 10");
while ($row = $feedback_stmt->fetch_assoc()) {
    $feedbacks[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 
  <style>
  .feedback-card {
    max-width: 600px;
    margin: auto;
    border: none;
    border-radius: 12px;
  }

  .star-rating {
    direction: rtl;
    font-size: 2rem;
    display: flex;
    justify-content: center;
    gap: 0.3rem;
  }

  .star-rating input[type="radio"] {
    display: none;
  }

  .star-rating label {
    color: #ccc;
    cursor: pointer;
    transition: color 0.2s;
  }

  .star-rating input[type="radio"]:checked ~ label,
  .star-rating label:hover,
  .star-rating label:hover ~ label {
    color: #ffc107;
  }

  textarea::placeholder {
    font-style: italic;
    color: #aaa;
  }

  .feedback-display {
    max-width: 800px;
    margin: 60px auto;
  }

  .feedback-box {
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
  }

  .feedback-box:hover {
    transform: scale(1.02);
  }

  .feedback-name {
    font-weight: 600;
    font-size: 1.2rem;
    margin-bottom: 8px;
    color: #333;
  }

  .feedback-stars {
    color: #ffc107;
    font-size: 1.4rem;
    margin-bottom: 10px;
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    background-color: rgba(0, 0, 0, 0.4);
    border-radius: 50%;
    padding: 10px;
  }
</style>


</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container mt-5">
  <div class="card feedback-card shadow-lg p-4">
    <h3 class="text-center text-primary mb-4">Submit Your Feedback</h3>
    <?= $message ?>

    <form method="POST">
      <div class="mb-4 text-center">
        <label class="form-label d-block mb-2">How would you rate your experience?</label>
        <div class="star-rating">
          <input type="radio" id="star5" name="rating" value="5"><label for="star5">&#9733;</label>
          <input type="radio" id="star4" name="rating" value="4"><label for="star4">&#9733;</label>
          <input type="radio" id="star3" name="rating" value="3"><label for="star3">&#9733;</label>
          <input type="radio" id="star2" name="rating" value="2"><label for="star2">&#9733;</label>
          <input type="radio" id="star1" name="rating" value="1"><label for="star1">&#9733;</label>
        </div>
      </div>

      <div class="mb-4">
        <label for="comment" class="form-label">Your Feedback</label>
        <textarea name="comment" id="comment" class="form-control" rows="4" placeholder="Write your thoughts or suggestions here..." required></textarea>
      </div>

      <button type="submit" class="btn btn-success w-100">Submit Feedback</button>
    </form>
  </div>

 <!-- Feedback Display Section -->
<div class="feedback-display mt-5">
  <h4 class="text-center mb-4">What Others Are Saying</h4>

  <?php if (count($feedbacks) > 0): ?>
    <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($feedbacks as $index => $feedback): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="feedback-box text-center mx-auto" style="max-width: 600px;">
              <div class="feedback-name"><?= htmlspecialchars($feedback['full_name']) ?></div>
              <div class="feedback-stars mb-2"><?= str_repeat("★", $feedback['rating']) . str_repeat("☆", 5 - $feedback['rating']) ?></div>
              <div class="feedback-comment text-muted"><?= nl2br(htmlspecialchars($feedback['comment'])) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No feedback submitted yet.</p>
  <?php endif; ?>
</div>


<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
