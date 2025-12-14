<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search
$search = $_GET['search'] ?? '';
$search_sql = "";
if (!empty($search)) {
    $escaped = $conn->real_escape_string($search);
    $search_sql = "WHERE full_name LIKE '%$escaped%' OR user_email LIKE '%$escaped%' OR user_p_no LIKE '%$escaped%' OR user_id LIKE '%$escaped%'";
}

// Count total
$countQuery = $conn->query("SELECT COUNT(*) AS total FROM users $search_sql");
$totalUsers = $countQuery->fetch_assoc()['total'];
$totalPages = ceil($totalUsers / $limit);

// Fetch users
$userQuery = $conn->query("
    SELECT * FROM users 
    $search_sql 
    ORDER BY user_id DESC 
    LIMIT $limit OFFSET $offset
");

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .badge-new {
        background-color: #28a745;
        color: white;
        font-size: 0.75rem;
        margin-left: 5px;
    }
  </style>
</head>
<body>
<?php include '../includes/admin_header.php'; ?>

<div class="container mt-5">
  <h2>Manage Users</h2>

  <!-- Search -->
  <form class="row g-2 mb-3" method="GET">
    <div class="col-md-10">
      <input type="text" name="search" class="form-control" placeholder="Search by name/email/phone/ID" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <?php if ($userQuery->num_rows > 0): ?>
    <table class="table table-bordered text-center">
      <thead class="table-dark">
        <tr>
          <th>User ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($user = $userQuery->fetch_assoc()): ?>
          <tr>
            <td><?= $user['user_id'] ?></td>
            <td>
              <?= htmlspecialchars($user['full_name']) ?>
              <?php if (date('Y-m-d', strtotime($user['created_at'])) == $today): ?>
                <span class="badge badge-new">New</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($user['user_email']) ?></td>
            <td><?= htmlspecialchars($user['user_p_no']) ?></td>
            <td><?= htmlspecialchars($user['user_address'] ?? 'N/A') ?></td>
            <td>
              <a href="?delete=<?= $user['user_id'] ?>" onclick="return confirm('Delete this user?')" class="btn btn-danger btn-sm">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <!-- Pagination -->
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php else: ?>
    <p>No users found.</p>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
