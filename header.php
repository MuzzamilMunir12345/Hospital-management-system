<?php
// admin/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>HMS Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f5f7fb}
    .sidebar {min-height:100vh; background:#fff; border-right:1px solid #ececec}
    .nav-link.active{background:linear-gradient(90deg,#0d6efd,#0b5ed7); color:#fff !important}
  </style>
</head>
<body>
<nav class="navbar navbar-expand bg-primary navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">HMS Admin</a>
    <div class="d-flex align-items-center">
      <span class="me-3 text-white">Welcome, <?=htmlspecialchars($_SESSION['admin_name'] ?? '')?></span>
      <a class="btn btn-sm btn-outline-light" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-2 p-3 sidebar">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='dashboard.php' ? 'active':''?>" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='departments.php' ? 'active':''?>" href="departments.php">Departments</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='services.php' ? 'active':''?>" href="services.php">Services</a></li>
        <!-- add other links: patients.php doctors.php pharmacy.php -->
      </ul>
    </aside>
    <main class="col-md-10 p-4">
