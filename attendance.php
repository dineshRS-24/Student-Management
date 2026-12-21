<?php
include "header.php";
$date = $_GET['date'] ?? date("Y-m-d");
$class_f = $_GET['class'] ?? '';

if(isset($_POST['save_attendance'])){
    $date = $_POST['date'];
    foreach($_POST['status'] as $sid => $st){
        $sid = (int)$sid;
        $st = mysqli_real_escape_string($conn, $st);
        mysqli_query($conn, "INSERT INTO student_attendance (student_id, date, status) VALUES ($sid, '$date', '$st') ON DUPLICATE KEY UPDATE status='$st'");
    }
    header("Location: attendance.php?date=$date&class=$class_f&msg=Attendance Saved");
    exit;
}

// FIX 1: WHERE s.status='Active' - NOT just status
$where = "WHERE s.status='Active'";
if($class_f) $where .= " AND s.class_name='$class_f'";

$students = mysqli_query($conn, "SELECT s.*, a.status as att_status FROM students s LEFT JOIN student_attendance a ON a.student_id=s.id AND a.date='$date' $where ORDER BY s.class_name, s.student_name");

// FIX 2: Counts - Use a.status for attendance, s.status for student
$cnt = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(CASE WHEN a.status='Present' THEN 1 END) p, COUNT(CASE WHEN a.status='Absent' THEN 1 END) a, COUNT(CASE WHEN a.status='Leave' THEN 1 END) l FROM students s LEFT JOIN student_attendance a ON a.student_id=s.id AND a.date='$date' $where"));
?>
<?php if(isset($_GET['msg'])) echo "<div class='alert alert-success'>".htmlspecialchars($_GET['msg'])."</div>"; ?>
<div class="card shadow mb-3">
<div class="card-body">
<form method="GET" class="row g-2"><div class="col-md-3">
<label>Date</label><input type="date" name="date" class="form-control" value="<?= $date ?>"></div>
<div class="col-md-3"><label>Class</label>
<select name="class" class="form-select"><option value="">All Classes</option>
<?php foreach(['1st','2nd','3rd','4th','5th','6th','7th','8th','9th','10th','11th','12th'] as $c) echo "<option ".($class_f==$c?'selected':'').">$c</option>"; ?></select></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100">View</button></div><div class="col-md-2 d-flex align-items-end"><a href="attendance.php?date=<?= date('Y-m-d') ?>" class="btn btn-outline-primary w-100">Today</a></div><div class="col-md-2 d-flex align-items-end"><a href="export_attendance.php?date=<?= $date ?>&class=<?= $class_f ?>" class="btn btn-success w-100">📥 Export Today Excel</a></div></form></div></div>
<div class="row g-3 mb-3">
<div class="col-md-4">
<div class="card bg-success text-white text-center"><div class="card-body py-2"><h6>✅ Present</h6>
<h2><?= $cnt['p'] ?? 0 ?></h2></div>
</div></div>
<div class="col-md-4"><div class="card bg-danger text-white text-center"><div class="card-body py-2"><h6>❌ Absent</h6><h2><?= $cnt['a'] ?? 0 ?></h2></div></div></div><div class="col-md-4"><div class="card bg-info text-white text-center"><div class="card-body py-2"><h6>🏖️ Leave</h6><h2><?= $cnt['l'] ?? 0 ?></h2></div></div></div></div>
<div class="card shadow"><div class="card-header bg-dark text-white"><b>Mark Attendance - <?= date("d F Y, l", strtotime($date)) ?> <?= $class_f ? " | Class: $class_f" : "" ?></b></div><form method="POST"><input type="hidden" name="date" value="<?= $date ?>"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Student</th><th>Class</th><th>Status</th></tr></thead><tbody>
<?php while($s = mysqli_fetch_assoc($students)): $cur = $s['att_status'] ?? 'Present'; ?><tr><td><b><?= htmlspecialchars($s['student_name']) ?></b><br><small><?= $s['admission_no'] ?></small></td><td><span class="badge bg-primary"><?= $s['class_name'] ?>-<?= $s['section'] ?></span> <?= $s['group_name'] ?></td><td><div class="btn-group"><input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="p<?= $s['id'] ?>" value="Present" <?= $cur=='Present'?'checked':'' ?>><label class="btn btn-outline-success btn-sm" for="p<?= $s['id'] ?>">Present</label><input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="a<?= $s['id'] ?>" value="Absent" <?= $cur=='Absent'?'checked':'' ?>><label class="btn btn-outline-danger btn-sm" for="a<?= $s['id'] ?>">Absent</label><input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="l<?= $s['id'] ?>" value="Leave" <?= $cur=='Leave'?'checked':'' ?>><label class="btn btn-outline-info btn-sm" for="l<?= $s['id'] ?>">Leave</label></div></td></tr><?php endwhile; ?>
</tbody>
</table></div>
<div class="p-3 d-flex gap-2"><button name="save_attendance" class="btn btn-primary px-4">💾 Save Attendance</button>
<a href="export_attendance.php?date=<?= $date ?>&class=<?= $class_f ?>" class="btn btn-success px-4">📥 Export This Date Excel</a>
<a href="export_attendance.php?date=<?= date('Y-m-d') ?>&class=" class="btn btn-outline-success px-4">📥 Export Today (All Classes)</a></div></form></div>
<?php include "footer.php"; ?>
