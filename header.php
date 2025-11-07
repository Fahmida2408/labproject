<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-layers"></i> Lab Project</a>
    <div class="d-flex align-items-center">
      <?php if(isset($_SESSION['user'])): ?>
        <a href="post.php" class="btn btn-light text-dark fw-semibold me-2">
          <i class="bi bi-pencil-square"></i> Post
        </a>
        <a href="logout.php" class="btn btn-danger fw-semibold">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-light fw-semibold me-2">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a href="signup.php" class="btn btn-success fw-semibold">
          <i class="bi bi-person-plus"></i> Sign Up
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container py-5">
