<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Missing Persons Reporting System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/missing_persons_system/assets/css/styles.css">
  <style>
    /* Push Footer Technique */
    html, body {
      height: 100%;
      margin: 0;
      overflow-y: auto;
    }
    .wrapper {
      min-height: 100%;
      margin-bottom: -50px; /* Negative margin equals footer height */
    }
    .push {
      height: 50px; /* Footer height */
    }

    /* Navbar Design Enhancements */
    .navbar {
      border-bottom: 2px solid #f1f1f1;
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.3em;
    }

    .navbar-nav .nav-link {
      font-size: 1.1em;
    }

    /* Search button only visible */
    .navbar-nav .search-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1em;
      padding-left: 10px;
    }

    .navbar-nav .search-btn button {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 4px;
    }

    .navbar-nav .search-btn button:hover {
      background-color: #0056b3;
    }

    /* Customizing navbar for mobile view */
    @media (max-width: 768px) {
      .navbar-nav .search-btn {
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/missing_persons_system/index.php">Missing Persons Reporting System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <!-- Search Button (only) for both logged-in and non-logged-in users -->
         
        <!-- <li class="nav-item search-btn">
          <form action="/missing_persons_system/reports/search_reports.php" method="GET">
            <button class="btn btn-outline-light" type="submit">Search</button>
          </form>
        </li> -->

        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/users/profile.php">Profile</a>
          </li>

          <?php if ($current_page !== 'index.php'): ?>
            <li class="nav-item">
              <a class="nav-link" href="/missing_persons_system/index.php">Home</a>
            </li>
          <?php endif; ?>

          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/reports/report_missing.php">Report Missing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/reports/report_found.php">Report Found</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/users/feedback.php">Feedback</a>
          </li>


          <li class="nav-item">
            <a class="nav-link btn btn-danger text-white" href="/missing_persons_system/users/logout.php">Logout</a>
          </li>
        <?php else: ?>
          <?php if ($current_page !== 'index.php'): ?>
            <li class="nav-item">
              <a class="nav-link" href="/missing_persons_system/index.php">Home</a>
            </li>
          <?php endif; ?>

          <!-- If the user is not logged in, clicking Report Missing or Report Found redirects them to login -->
          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/users/login.php?redirect_to=/missing_persons_system/reports/report_missing.php">Report Missing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/missing_persons_system/users/login.php?redirect_to=/missing_persons_system/reports/report_found.php">Report Found</a>
          </li>

          <li class="nav-item">
            <a class="nav-link btn btn-secondary text-white" href="/missing_persons_system/users/login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link btn btn-light" href="/missing_persons_system/users/register.php">Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="wrapper">
<!-- Begin main content -->
<main class="container my-5">
