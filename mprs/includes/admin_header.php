<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ensure only an admin can access these pages
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: /missing_persons_system/admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/missing_persons_system/assets/css/styles.css">
  <style>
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
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <!-- Admin brand or link back to dashboard -->
    <a class="navbar-brand" href="/missing_persons_system/admin/dashboard.php">Admin Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav ms-auto">
        <!-- Admin links -->
        <li class="nav-item">
          <a class="nav-link" href="/missing_persons_system/admin/verify_reports.php">Verify Reports</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/missing_persons_system/admin/manage_users.php">Manage Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/missing_persons_system/admin/admin_possible_matches.php">Possible Matches</a>
        </li>
        <!-- Admin logout button -->
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white" href="/missing_persons_system/admin_logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="wrapper">
<main class="container my-5">
