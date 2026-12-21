<?php
require 'config/database.php'; require 'includes/auth.php'; require_login();
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $studentId=(int)($_POST['student_id']??0); $date=$_POST['attendance_date']??''; $status=$_POST['status']??'';
    $validDate = DateTime::createFromFormat('Y-m-d',$date);
    if (!$studentId || !$validDate || $validDate->format('Y-m-d')!==$date || !in_array($status,['Present','Absent','Late'],true)) $message='Please enter valid attendance details.';
    else {
        $stmt=$pdo->prepare('INSERT INTO attendance(student_id,attendance_date,status) VALUES(?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)');
        $stmt->execute([$studentId,$date,$status]); $message='Attendance saved.';
    }
}
$students=$pdo->query('SELECT id,student_no,full_name FROM students ORDER BY full_name')->fetchAll();
$records=$pdo->query('SELECT a.attendance_date,a.status,s.student_no,s.full_name FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY a.attendance_date DESC,s.full_name LIMIT 100')->fetchAll();
$page_title='Attendance | AttendEase'; require 'includes/header.php';
?>
<h1>Attendance Records</h1><section class="panel">
<h2>Record Attendance</h2><?php if($message): ?><p class="notice"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
<label>Student</label><select name="student_id" required><option value="">Choose student</option>
<?php foreach($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['student_no'].' - '.$s['full_name']) ?></option><?php endforeach; ?></select>
<label>Date</label><input type="date" name="attendance_date" value="<?= date('Y-m-d') ?>" required>
<label>Status</label><select name="status"><option>Present</option><option>Absent</option><option>Late</option></select>
<button class="btn" type="submit">Save Attendance</button></form></section>
<section class="panel"><h2>Recent Attendance</h2><table><tr><th>Date</th><th>Student No.</th><th>Name</th><th>Status</th></tr>
<?php foreach($records as $r): ?><tr><td><?= htmlspecialchars($r['attendance_date']) ?></td><td><?= htmlspecialchars($r['student_no']) ?></td><td><?= htmlspecialchars($r['full_name']) ?></td><td><?= htmlspecialchars($r['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$records): ?><tr><td colspan="4">No attendance records yet.</td></tr><?php endif; ?></table></section>
<?php require 'includes/footer.php'; ?>
