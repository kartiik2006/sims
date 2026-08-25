<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$user = getUser();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMS - <?= $pageTitle ?? 'Dashboard' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
    <button class="mobile-menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><div class="logo-icon">S</div><span class="logo-text">SIMS</span></div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item <?= $currentPage === 'dashboard' ? 'nav-active' : '' ?>"><i class="fas fa-home"></i><span>Dashboard</span></a>
            <a href="students.php" class="nav-item <?= $currentPage === 'students' ? 'nav-active' : '' ?>"><i class="fas fa-users"></i><span>Students</span></a>
            <a href="courses.php" class="nav-item <?= $currentPage === 'courses' ? 'nav-active' : '' ?>"><i class="fas fa-book"></i><span>Courses</span></a>
            <a href="attendance.php" class="nav-item <?= $currentPage === 'attendance' ? 'nav-active' : '' ?>"><i class="fas fa-check-square"></i><span>Attendance</span></a>
            <a href="marks.php" class="nav-item <?= $currentPage === 'marks' ? 'nav-active' : '' ?>"><i class="fas fa-award"></i><span>Marks</span></a>
            <a href="reports.php" class="nav-item <?= $currentPage === 'reports' ? 'nav-active' : '' ?>"><i class="fas fa-file-alt"></i><span>Reports</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($user['username']) ?></span>
                    <span class="badge badge-<?= $user['role'] ?>"><?= $user['role'] ?></span>
                </div>
            </div>
            <a href="logout.php" class="logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>
    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>
    <main class="main-content">
