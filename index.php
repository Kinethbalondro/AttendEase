<?php
require 'config/database.php';
require 'includes/auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, password FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: dashboard.php'); exit;
        }
        $error = 'Invalid username or password.';
    }
}
$page_title = 'Welcome | AttendEase';
require 'includes/header.php';
?>
<section class="hero">
<h1>Welcome to AttendEase</h1>
<p>A simple student attendance record management system. Browse student records, record daily attendance, and view a quick dashboard.</p>
</section>

<section class="panel">
<h2>Login</h2>
<?php if ($error): ?><p class="notice error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Username</label><input type="text" name="username" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn" type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Create account</a></p>
</section>

<div class="grid">
 <section class="panel"><h2>Dashboard</h2><p>View student totals and attendance summaries.</p></section>
 <section class="panel"><h2>Student Records</h2><p>Add, edit, and remove student information.</p></section>
 <section class="panel"><h2>Attendance</h2><p>Record Present, Absent, Late, or Excused status by date.</p></section>
 <section class="panel"><h2>Secure Access</h2><p>Administrator pages require a login.</p></section>
</div>
<?php require 'includes/footer.php'; ?>