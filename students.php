<?php
require 'config/database.php'; require 'includes/auth.php'; require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM students WHERE id=?'); $stmt->execute([(int)($_POST['id'] ?? 0)]);
        header('Location: students.php'); exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $no = trim($_POST['student_no'] ?? ''); $name = trim($_POST['full_name'] ?? '');
    $course = trim($_POST['course'] ?? ''); $year = trim($_POST['year_level'] ?? '');
    if ($no === '' || $name === '' || $course === '' || $year === '') $error = 'Please complete all fields.';
    else {
        try {
            if ($action === 'update') {
                $stmt=$pdo->prepare('UPDATE students SET student_no=?,full_name=?,course=?,year_level=? WHERE id=?');
                $stmt->execute([$no,$name,$course,$year,$id]);
            } else {
                $stmt=$pdo->prepare('INSERT INTO students(student_no,full_name,course,year_level) VALUES(?,?,?,?)');
                $stmt->execute([$no,$name,$course,$year]);
            }
            header('Location: students.php'); exit;
        } catch (PDOException $e) { $error = 'Student number already exists or the data could not be saved.'; }
    }
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM students WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$students=$pdo->query('SELECT * FROM students ORDER BY full_name')->fetchAll();
$page_title='Students | AttendEase'; require 'includes/header.php';
?>
<h1>Student Records</h1>
<section class="panel">
<h2><?= $edit ? 'Edit Student' : 'Add Student' ?></h2>
<?php if ($error): ?><p class="notice error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
<label>Student Number</label><input name="student_no" required maxlength="30" value="<?= htmlspecialchars($edit['student_no'] ?? '') ?>">
<label>Full Name</label><input name="full_name" required maxlength="120" value="<?= htmlspecialchars($edit['full_name'] ?? '') ?>">
<label>Course</label><input name="course" required value="<?= htmlspecialchars($edit['course'] ?? '') ?>" placeholder="e.g. BSIT">
<label>Year Level</label><select name="year_level" required>
<?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $y): ?><option <?= (($edit['year_level'] ?? '')===$y)?'selected':'' ?>><?= $y ?></option><?php endforeach; ?>
</select>
<div class="actions"><button class="btn" type="submit"><?= $edit ? 'Update Student' : 'Add Student' ?></button><?php if ($edit): ?><a class="btn secondary" href="students.php">Cancel</a><?php endif; ?></div>
</form></section>
<section class="panel"><h2>Student List</h2>
<table><tr><th>Student No.</th><th>Name</th><th>Course</th><th>Year</th><th>Actions</th></tr>
<?php foreach($students as $s): ?><tr>
<td><?= htmlspecialchars($s['student_no']) ?></td><td><?= htmlspecialchars($s['full_name']) ?></td><td><?= htmlspecialchars($s['course']) ?></td><td><?= htmlspecialchars($s['year_level']) ?></td>
<td class="actions"><a class="btn secondary" href="?edit=<?= (int)$s['id'] ?>">Edit</a>
<form class="inline" method="post" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn danger" type="submit">Delete</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$students): ?><tr><td colspan="5">No student records yet.</td></tr><?php endif; ?>
</table></section>
<?php require 'includes/footer.php'; ?>
