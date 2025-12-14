<?php
session_start();
include '../includes/db.php'; // Include database connection

// Grab all the GET-vars
$reportID    = $_GET['report_id']    ?? '';
$searchQuery = $_GET['search_query'] ?? '';
$type        = $_GET['type']         ?? '';    // New: missing/found
$gender      = $_GET['gender']       ?? '';
$location    = $_GET['location']     ?? '';
$dateMissing = $_GET['date_missing'] ?? '';

// Build the base SQL
$sql = "
  SELECT
    r.*,
    u.full_name,
    u.user_email,
    u.user_p_no
  FROM reports AS r
  JOIN users   AS u ON r.user_id = u.user_id
  WHERE 1
";

// Name filter (search both missing and found names)
if ($searchQuery !== '') {
    $q = $conn->real_escape_string($searchQuery);
    $sql .= "
      AND (
           r.missing_p_name LIKE '%{$q}%'
        OR r.found_p_name   LIKE '%{$q}%'
      )
    ";
}

// Type filter
if ($type === 'missing') {
    $sql .= " AND r.missing_p_name <> '' ";
} elseif ($type === 'found') {
    $sql .= " AND r.found_p_name   <> '' ";
}

// Report ID filter
if ($reportID !== '') {
    $id = $conn->real_escape_string($reportID);
    $sql .= " AND r.report_id LIKE '%{$id}%' ";
}

// Gender filter (apply to the chosen type or both)
if ($gender !== '') {
    $g = $conn->real_escape_string($gender);
    if ($type === 'missing') {
        $sql .= " AND r.missing_p_gender LIKE '{$g}' ";
    } elseif ($type === 'found') {
        $sql .= " AND r.found_p_gender   LIKE '{$g}' ";
    } else {
        $sql .= "
          AND (
               r.missing_p_gender LIKE '{$g}'
            OR r.found_p_gender   LIKE '{$g}'
          )
        ";
    }
}

// Location filter
if ($location !== '') {
    $loc = $conn->real_escape_string($location);
    $sql .= "
      AND (
           r.missing_location LIKE '%{$loc}%'
        OR r.found_location   LIKE '%{$loc}%'
      )
    ";
}

// Date filter
if ($dateMissing !== '') {
    $d = $conn->real_escape_string($dateMissing);
    $sql .= "
      AND (
           r.date_of_missing LIKE '%{$d}%'
        OR r.date_of_found   LIKE '%{$d}%'
      )
    ";
}

$sql .= " ORDER BY r.report_id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Search Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
  <style>
    .search-form {
      margin: 2rem 0;
      padding: 2rem;
      background: #f7f7f7;
      border-radius: .5rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .search-form .form-label { font-weight: 600; }
    .search-form .form-control,
    .search-form .form-select {
      border-radius: .25rem;
    }
    .table th { background: #007bff; color: #fff; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
  <form class="row search-form" method="GET">
    <h2 class="text-center mb-4">Search Reports</h2>

    <div class="col-md-3 mb-3">
      <label class="form-label" for="report_id">Report ID</label>
      <input type="text" id="report_id" name="report_id"
             class="form-control"
             value="<?= htmlspecialchars($reportID) ?>">
    </div>

    <div class="col-md-3 mb-3">
      <label class="form-label" for="search_query">Name</label>
      <input type="text" id="search_query" name="search_query"
             class="form-control"
             value="<?= htmlspecialchars($searchQuery) ?>">
    </div>

    <div class="col-md-2 mb-3">
      <label class="form-label" for="type">Type</label>
      <select id="type" name="type" class="form-select">
        <option value=""        <?= $type===''        ? 'selected' : '' ?>>All Types</option>
        <option value="missing" <?= $type==='missing' ? 'selected' : '' ?>>Missing</option>
        <option value="found"   <?= $type==='found'   ? 'selected' : '' ?>>Found</option>
      </select>
    </div>

    <div class="col-md-2 mb-3">
      <label class="form-label" for="gender">Gender</label>
      <select id="gender" name="gender" class="form-select">
        <option value=""       <?= $gender===''      ? 'selected' : '' ?>>All Genders</option>
        <option value="Male"   <?= $gender==='Male'   ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $gender==='Female' ? 'selected' : '' ?>>Female</option>
        <option value="Other"  <?= $gender==='Other'  ? 'selected' : '' ?>>Other</option>
      </select>
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label" for="location">Location</label>
      <input type="text" id="location" name="location"
             class="form-control"
             value="<?= htmlspecialchars($location) ?>">
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label" for="date_missing">Date</label>
      <input type="date" id="date_missing" name="date_missing"
             class="form-control"
             value="<?= htmlspecialchars($dateMissing) ?>">
    </div>

    <div class="col-md-4 mb-3 align-self-end">
      <button type="submit" class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <h3>Search Results</h3>
  <?php if ($result->num_rows): ?>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Age</th>
          <!-- ADDED: Type column -->
          <th>Type</th>
          <th>Gender</th>
          <th>Location</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php while($r = $result->fetch_assoc()): ?>
        <?php
          $isMissing = (bool) strlen($r['missing_p_name']);
          $name      = $isMissing ? $r['missing_p_name'] : $r['found_p_name'];
          $age       = $isMissing ? $r['missing_p_age']  : $r['found_p_age'];
          $gender    = $isMissing ? $r['missing_p_gender'] : $r['found_p_gender'];
          $loc       = $isMissing ? $r['missing_location'] : $r['found_location'];
          $date      = $isMissing ? $r['date_of_missing']   : $r['date_of_found'];
          $labelType = $isMissing ? 'Missing' : 'Found';
        ?>
        <tr>
          <td><?= htmlspecialchars($r['report_id']) ?></td>
          <td><?= htmlspecialchars($name) ?></td>
          <td><?= htmlspecialchars($age) ?></td>
          <!-- ADDED: display Missing/Found -->
          <td><?= $labelType ?></td>
          <td><?= htmlspecialchars($gender) ?></td>
          <td><?= htmlspecialchars($loc) ?></td>
          <td><?= htmlspecialchars($date) ?></td>
          <td>
            <a href="view_report.php?id=<?= $r['report_id'] ?>"
               class="btn btn-info btn-sm">View</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-muted">No reports found.</p>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
