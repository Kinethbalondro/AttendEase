<?php
require 'config/database.php';
require 'includes/auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid email or password.';
}
$page_title = 'Login | AttendEase';
require 'includes/header.php';
?>
<section class="panel">
<h1> Login</h1>
<?php if ($error): ?><p class="notice error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Email</label><input type="email" name="email" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn" type="submit">Login</button>
</form>
<p><b>Demo:</b> admin@attendease.com / password</p>
</section>
<?php require 'includes/footer.php'; ?>
