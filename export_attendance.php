<?php
include "db.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$date = $_GET['date'] ?? date("Y-m-d");
$class_f = $_GET['class'] ?? '';

// Excel Headers - Forces browser to download as .xls
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Attendance_".$date.($class_f ? "_".$class_f : "_All").".xls");
header("Pragma: no-cache");
header("Expires: 0");

$where = "WHERE s.status='Active'";
if($class_f) $where .= " AND s.class_name='$class_f'";

$q = mysqli_query($conn, "SELECT s.*, a.status as att_status FROM students s LEFT JOIN student_attendance a ON a.student_id=s.id AND a.date='$date' $where ORDER BY s.class_name, s.section, s.student_name");

// Count for summary
$cnt = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(CASE WHEN a.status='Present' THEN 1 END) p, COUNT(CASE WHEN a.status='Absent' THEN 1 END) a, COUNT(CASE WHEN a.status='Leave' THEN 1 END) l, COUNT(*) total FROM students s LEFT JOIN student_attendance a ON a.student_id=s.id AND a.date='$date' $where"));
?>
<table border="1">
<tr><td colspan="8" align="center"><b>GOVT. HR. SEC. SCHOOL - COIMBATORE</b></td></tr>
<tr><td colspan="8" align="center"><b>Daily Attendance Report - <?= date("d-m-Y, l", strtotime($date)) ?> <?= $class_f ? " | Class: $class_f" : " | All Classes" ?></b></td></tr>
<tr><td colspan="8" align="center">Total: <?= $cnt['total'] ?> | Present: <?= $cnt['p'] ?> | Absent: <?= $cnt['a'] ?> | Leave: <?= $cnt['l'] ?> | Not Marked: <?= $cnt['total'] - $cnt['p'] - $cnt['a'] - $cnt['l'] ?></td></tr>
<tr><th>S.No</th><th>Admission No</th><th>EMIS No</th><th>Student Name</th><th>Class</th><th>Section</th><th>Group</th><th>Status</th></tr>
<?php $i=1; while($r = mysqli_fetch_assoc($q)): $st = $r['att_status'] ?? 'Not Marked'; ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $r['admission_no'] ?></td>
<td><?= $r['emis_no'] ?></td>
<td><?= htmlspecialchars($r['student_name']) ?></td>
<td><?= $r['class_name'] ?></td>
<td><?= $r['section'] ?></td>
<td><?= $r['group_name'] ?: '-' ?></td>
<td><?= $st ?></td>
</tr>
<?php endwhile; ?>
</table>
