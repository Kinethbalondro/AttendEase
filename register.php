<?php
require 'config/database.php';
require 'includes/auth.php';

$errors = [];
$success = '';
$fullName = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName === '') { $errors[] = 'Full name is required.'; }
    if ($username === '') { $errors[] = 'Username is required.'; }
    elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3-50 characters (letters, numbers, underscore only).';
    }
    if ($password === '') { $errors[] = 'Password is required.'; }
    elseif (strlen($password) < 8) { $errors[] = 'Password must be at least 8 characters.'; }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $check->execute([$username]);
        if ($check->fetch()) {
            $errors[] = 'Username is already taken. Please choose another.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (full_name, username, password) VALUES (?, ?, ?)');
            $stmt->execute([$fullName, $username, password_hash($password, PASSWORD_DEFAULT)]);
            $success = 'Account created! You can now log in.';
            $fullName = '';
            $username = '';
        }
    }
}
$page_title = 'Create Account | AttendEase';
require 'includes/header.php';
?>
<style>
.back-btn {
  position: fixed; top: 90px; left: 24px;
  width: 42px; height: 42px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  background: #fff; color: #145c45; text-decoration: none;
  font-size: 24px; font-weight: bold;
  border: 1px solid #c9d6d0; box-shadow: 0 2px 8px rgba(0,0,0,.12);
}
.back-btn:hover { background: #145c45; color: #fff; }
</style>
<a href="index.php" class="back-btn" title="Back">&#8592;</a>

<section class="panel">
<h1>Create your Account Now!</h1>
<p><a href="index.php">I already have an Account&gt;&gt;</a></p>
<?php foreach ($errors as $e): ?><p class="notice error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
<?php if ($success): ?><p class="notice"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<form method="post" id="regForm" novalidate>
<label>Full Name</label><input type="text" name="full_name" placeholder="Enter your fullname" value="<?= htmlspecialchars($fullName) ?>" required>
<label>Username</label><input type="text" name="username" placeholder="Enter your desired username" value="<?= htmlspecialchars($username) ?>" required>
<label>Password</label><input type="password" name="password" placeholder="A minimum of 8 characters" required>
<button class="btn" type="submit">REGISTER</button>
<button class="btn" type="button" onclick="clearForm()">CLEAR</button>
</form>
</section>
<script>
function clearForm() {
  document.querySelectorAll('#regForm input').forEach(i => i.value = '');
  document.querySelectorAll('.notice').forEach(e => e.remove());
}
document.getElementById('regForm').addEventListener('submit', function (e) {
  for (const i of this.querySelectorAll('input')) {
    if (i.value.trim() === '') { alert('All fields are required.'); i.focus(); e.preventDefault(); return; }
  }
  if (this.password.value.length < 8) { alert('Password must be at least 8 characters.'); e.preventDefault(); }
});
</script>
<?php require 'includes/footer.php'; ?>