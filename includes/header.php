<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$page_title = $page_title ?? 'AttendEase';
$logged_in = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="stylesheet" href="assets/style.css">
<style>
body { margin: 0; }
.ae-bar { background: #145c45; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding: 16px 6%; }
.ae-bar a { color: #fff; text-decoration: none; }
.ae-bar .ae-brand { font-size: 23px; font-weight: bold; }
.ae-links a { margin-left: 18px; }
.back-btn { position: fixed; top: 90px; left: 24px; width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #fff; color: #145c45; text-decoration: none; font-size: 24px; border: 1px solid #c9d6d0; z-index: 1000; }
.ae-left { display: flex; align-items: center; gap: 14px; } .back-btn { position: static; width: 34px; height: 34px; font-size: 20px; background: transparent; border: 1px solid #fff; } .back-btn { border: none; } </style>
</head>
<body>
<div class="ae-bar">
  <div class="ae-left"><?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?><a href="javascript:history.back()" class="back-btn" title="Back"><svg width="34" height="26" viewBox="0 0 24 24" preserveAspectRatio="none" fill="none" stroke="#fff" stroke-width="2" stroke-linejoin="round"><polygon points="2,12 11,4 11,8 22,8 22,16 11,16 11,20"/></svg></a><?php endif; ?><a class="ae-brand" href="index.php">AttendEase</a></div>
  <div class="ae-links">
    <a href="index.php">Home</a>
    <?php if ($logged_in): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="students.php">Students</a>
      <a href="attendance.php">Attendance</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="index.php">Login</a>
    <?php endif; ?>
  </div>
</div>
<main class="container">


