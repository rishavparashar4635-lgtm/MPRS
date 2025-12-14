<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch counters
$totalReports = $conn->query("SELECT COUNT(*) AS count FROM reports")->fetch_assoc()['count'];
$missingCount = $conn->query("SELECT COUNT(*) AS count FROM reports WHERE missing_p_name <> ''")->fetch_assoc()['count'];
$foundCount   = $conn->query("SELECT COUNT(*) AS count FROM reports WHERE found_p_name   <> ''")->fetch_assoc()['count'];
$totalMatches = $conn->query("SELECT COUNT(*) AS count FROM matches")->fetch_assoc()['count'];


// Fetch feedback
$feedbacks = [];
$feedback_stmt = $conn->query("SELECT f.rating, f.comment, u.full_name 
                               FROM feedback f 
                               JOIN users u ON f.user_id = u.user_id 
                               ORDER BY f.id DESC LIMIT 10");
while ($row = $feedback_stmt->fetch_assoc()) {
    $feedbacks[] = $row;
}
?>




<style>
  .container {
    max-width: 1200px;
    margin: 0 auto;
  }

  .counter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin: 50px 0;
  }

  .counter-card {
    /* each card takes up roughly 25% of the row, minus the gap */
    flex: 1 1 calc(25% - 1rem);
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    padding: 2rem 1rem;
    border-radius: 8px;
    transition: transform 0.2s ease;
  }

  .counter-card:hover {
    transform: scale(1.05);
  }

  .counter-card h3 {
    margin-bottom: 0.5rem;
    color: #0066cc;
    font-size: 1.75rem;
    font-weight: 700;
  }

  .counter-card p {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 500;
  }

  /* allow entire card to be clickable without altering its look */
  .counter-link {
    display: block;
    color: inherit;
    text-decoration: none;
  }

  /* rest of your existing styles unchanged... */
</style>



<style>
  .container {
    max-width: 1200px;
    margin: 0 auto;
  }

  
  .counter-card:hover {
    transform: scale(1.05);
  }

  .counter-card h3 {
    color: #0066cc;
    font-size: 2rem;
    font-weight: 700;
  }

  .counter-card p {
    font-size: 1.5rem;
    font-weight: 500;
  }

  #reportCarousel {
    margin-top: 40px;
    background-color: #f1f3f5;
    padding: 20px 0;
    border-radius: 12px;
  }

  .carousel-item .card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-right: 20px;
    flex-shrink: 0;
    width: 18rem;
  }

  .carousel-item .card img {
    height: 200px;
    object-fit: cover;
    border-radius: 10px 10px 0 0;
  }

  .carousel-item .card-body {
    padding: 15px;
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    background-color: rgba(0, 0, 0, 0.5);
    padding: 12px;
    border-radius: 50%;
  }

  .section-header {
    font-size: 1.8rem;
    font-weight: 600;
    color: #343a40;
    text-align: center;
    margin-bottom: 30px;
  }

  .feedback-carousel .carousel-inner {
    text-align: center;
    padding: 20px 0;
  }

  .feedback-box {
    max-width: 600px;
    margin: auto;
    padding: 20px;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 12px;
  }

  .feedback-stars {
    color: #ffc107;
    font-size: 1.3rem;
  }

  .feedback-name {
    font-weight: bold;
    font-size: 1.2rem;
  }

  footer {
    background-color: #0066cc;
    padding: 20px;
    color: white;
    text-align: center;
    margin-top: 50px;
  }
</style>



<style>
  .container {
    max-width: 1200px;
    margin: 0 auto;
  }

  .counter-row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
    margin: 50px 0;
  }

  .counter-card {
    flex: 1 1 22%;
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    padding: 30px;
    border-radius: 8px;
    transition: transform 0.3s ease;
  }

  .counter-card:hover {
    transform: scale(1.05);
  }

  .counter-card h3 {
    color: #0066cc;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: .5rem;
  }

  .counter-card p {
    font-size: 1.5rem;
    font-weight: 500;
    margin: 0;
  }

  /* ... rest of your existing styles unchanged ... */
</style>
<style>
  .container { max-width: 1200px; margin: 0 auto; }
  .counter-row {
    display: flex; flex-wrap: wrap; gap: 1rem;
    justify-content: space-between;
    margin: 50px 0;
  }
  .counter-card {
    flex: 1 1 calc(25% - 1rem);
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    padding: 2rem 1rem;
    transition: transform 0.2s ease;
  }
  .counter-card:hover { transform: scale(1.05); }
  .counter-card h3 {
    margin-bottom: 0.5rem;
    color: #0066cc;
    font-size: 1.75rem;
    font-weight: 700;
  }
  .counter-card p {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 500;
  }
  /* allow entire card to be clickable */
  .counter-link {
    display: block;
    text-decoration: none;
    color: inherit;
  }
</style>


<div class="container">
  <div class="counter-row">
    <!-- Total Reports -->
    <a href="reports/search_reports.php" class="counter-link">
      <div class="counter-card">
        <h3>Total Reports</h3>
        <p><?= $totalReports ?></p>
      </div>
    </a>

    <!-- Total Missing -->
    <a href="reports/search_reports.php?type=missing" class="counter-link">
      <div class="counter-card">
        <h3>Total Missing</h3>
        <p><?= $missingCount ?></p>
      </div>
    </a>

    <!-- Total Found -->
    <a href="reports/search_reports.php?type=found" class="counter-link">
      <div class="counter-card">
        <h3>Total Found</h3>
        <p><?= $foundCount ?></p>
      </div>
    </a>

    <!-- Total Matches (not clickable) -->
    <div class="counter-card">
      <h3>Total Matches</h3>
      <p><?= $totalMatches ?></p>
    </div>
  </div>

  <!-- rest unchanged... -->


  <!-- Report Carousel -->
  <div id="reportCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php
      $result = $conn->query("SELECT r.*, u.full_name, u.user_p_no FROM reports r JOIN users u ON r.user_id = u.user_id ORDER BY r.report_id DESC LIMIT 5");
      if ($result->num_rows === 0) {
        echo '<div class="carousel-item active"><div class="card mx-auto"><div class="card-body"><p>No reports available.</p></div></div></div>';
      } else {
        $active = true;
        while ($row = $result->fetch_assoc()):
          $isMissing = !empty($row['missing_p_name']);
          $name = $isMissing ? $row['missing_p_name'] : $row['found_p_name'];
          $age = $isMissing ? $row['missing_p_age'] : $row['found_p_age'];
          $photo = $isMissing ? $row['missing_p_photo'] : $row['found_p_photo'];
          $date = $isMissing ? $row['date_of_missing'] : $row['date_of_found'];
          $dateLabel = $isMissing ? "Missing Since" : "Found On";
      ?>
      <div class="carousel-item <?= $active ? 'active' : '' ?>">
        <div class="card mx-auto" style="width: 18rem;">
          <img src="assets/images/<?= htmlspecialchars($photo ?: 'default.png') ?>" class="card-img-top" alt="Report Image">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($name) ?></h5>
            <p class="card-text">Age: <?= htmlspecialchars($age) ?></p>
            <p class="card-text">Reported by: <?= htmlspecialchars($row['full_name']) ?> (<?= htmlspecialchars($row['user_p_no']) ?>)</p>
            <p class="card-text"><small class="text-muted"><?= $dateLabel ?>: <?= htmlspecialchars($date) ?></small></p>
          </div>
        </div>
      </div>
      <?php $active = false; endwhile; } ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#reportCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#reportCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Feedback Slider -->
  <h3 class="section-header">What Others Are Saying</h3>
  <?php if (count($feedbacks) > 0): ?>
    <div id="feedbackCarousel" class="carousel slide feedback-carousel" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($feedbacks as $index => $f): ?>
        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
          <div class="feedback-box">
            <div class="feedback-name"><?= htmlspecialchars($f['full_name']) ?></div>
            <div class="feedback-stars"><?= str_repeat("★", $f['rating']) . str_repeat("☆", 5 - $f['rating']) ?></div>
            <div class="text-muted mt-2"><?= nl2br(htmlspecialchars($f['comment'])) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No feedback submitted yet.</p>
  <?php endif; ?>

  <!-- How We Work Section -->
  <div class="row mb-5 mt-5">
    <div class="col-md-6">
      <h3 class="section-header">How We Solve The Problem</h3>
      <p class="section-description">
        We collect reports of missing and found persons, use advanced matching algorithms, and verify results through our admin panel to help reunite families.
      </p>
    </div>
    <div class="col-md-6 section-image">
      <img src="assets/images/how_we_work.webp" alt="How We Work" class="img-fluid">
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
