<?php
$page_title = 'Welcome | AttendEase';
require 'includes/header.php';
?>
<section class="hero">
<h1>Welcome to AttendEase</h1>
<p>A simple student attendance record management system. Browse student records, record daily attendance, and view a quick dashboard.</p>
<a class="btn" href="login.php"> Login</a>
</section>
<div class="grid">
 <section class="panel"><h2>Dashboard</h2><p>View student totals and attendance summaries.</p></section>
 <section class="panel"><h2>Student Records</h2><p>Add, edit, and remove student information.</p></section>
 <section class="panel"><h2>Attendance</h2><p>Record Present, Absent, or Late status by date.</p></section>
 <section class="panel"><h2>Secure Access</h2><p>Administrator pages require a login.</p></section>
</div>
<?php require 'includes/footer.php'; ?>
