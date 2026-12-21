<?php
require 'config/database.php'; require 'includes/auth.php'; require_login();
$totalStudents = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date=? AND status='Present'");
$stmt->execute([$today]); $present = (int)$stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date=? AND status='Absent'");
$stmt->execute([$today]); $absent = (int)$stmt->fetchColumn();
$page_title = 'Dashboard | AttendEase'; require 'includes/header.php';
?>
<h1>Dashboard</h1><p>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>.</p>
<div class="grid">
<div class="stat">Total Students<strong><?= $totalStudents ?></strong></div>
<div class="stat">Present Today<strong><?= $present ?></strong></div>
<div class="stat">Absent Today<strong><?= $absent ?></strong></div>
</div>
<div class="panel actions"><a class="btn" href="students.php">Manage Students</a><a class="btn secondary" href="attendance.php">Record Attendance</a></div>
<?php require 'includes/footer.php'; ?>
