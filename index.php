<?php include "header.php";
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE status='Active'"))['c'];
$boys = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE gender='Male' AND status='Active'"))['c'];
$girls = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE gender='Female' AND status='Active'"))['c'];
$bio = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE group_name='Bio-Maths'"))['c'];
$cs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE group_name='Computer-Maths'"))['c'];
$com = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM students WHERE group_name='Commerce'"))['c'];
$today = date("Y-m-d");
$present_today = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM student_attendance WHERE date='$today' AND status='Present'"))['c'];
$recent = mysqli_query($conn,"SELECT * FROM students ORDER BY id DESC LIMIT 6");
$classwise = mysqli_query($conn,"SELECT class_name, COUNT(*) c FROM students WHERE status='Active' GROUP BY class_name ORDER BY class_name");
?>
<?php if(isset($_GET['msg'])) echo "<div class='alert alert-success alert-dismissible fade show'>".htmlspecialchars($_GET['msg'])."<button class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
<div class="row g-3 mb-4">
<div class="col-md-2"><div class="card bg-primary text-white shadow"><div class="card-body"><h6>Total Students</h6><h2><?= $total ?></h2><small>Active</small></div></div></div>
<div class="col-md-2"><div class="card bg-info text-white shadow"><div class="card-body"><h6>Boys</h6><h2><?= $boys ?></h2></div></div></div>
<div class="col-md-2"><div class="card bg-danger text-white shadow"><div class="card-body"><h6>Girls</h6><h2><?= $girls ?></h2></div></div></div>
<div class="col-md-2"><div class="card bg-success text-white shadow"><div class="card-body"><h6>Bio-Maths</h6><h2><?= $bio ?></h2></div></div></div>
<div class="col-md-2"><div class="card bg-warning text-dark shadow"><div class="card-body"><h6>Comp-Maths</h6><h2><?= $cs ?></h2></div></div></div>
<div class="col-md-2"><div class="card bg-dark text-white shadow"><div class="card-body"><h6>Commerce</h6><h2><?= $com ?></h2></div></div></div>
</div>
<div class="row g-3">
<div class="col-md-8"><div class="card shadow"><div class="card-header d-flex justify-content-between"><b>Recent Students</b><a href="students.php" class="btn btn-sm btn-primary">View All</a></div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Photo</th><th>Name</th><th>Class</th><th>Group</th><th>Action</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($recent)): ?><tr><td><?php if($r['photo']!='default.png' && file_exists("uploads/".$r['photo'])): ?><img src="uploads/<?= $r['photo'] ?>" style="width:40px;height:40px;object-fit:cover;border-radius:50%;"><?php else: ?><div class="bg-success text-white d-flex align-items-center justify-content-center" style="width:40px;height:40px;border-radius:50%;font-weight:bold;"><?= strtoupper(substr($r['student_name'],0,1)) ?></div><?php endif; ?></td><td><b><?= htmlspecialchars($r['student_name']) ?></b><br><small><?= $r['admission_no'] ?> | EMIS: <?= $r['emis_no'] ?></small></td><td><span class="badge bg-primary"><?= $r['class_name'] ?> - <?= $r['section'] ?></span></td><td><?= $r['group_name'] ?: '-' ?></td><td><a href="id_card.php?student_id=<?= $r['id'] ?>" target="_blank" class="btn btn-sm btn-outline-dark">🪪 ID</a> <a href="add_marks.php?student_id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-success">Marks</a></td></tr><?php endwhile; ?>
</tbody></table></div></div></div>
<div class="col-md-4"><div class="card shadow"><div class="card-header"><b>Class Wise + Today Attendance</b></div><ul class="list-group list-group-flush"><?php while($c=mysqli_fetch_assoc($classwise)): ?><li class="list-group-item d-flex justify-content-between"><?= $c['class_name'] ?><span class="badge bg-primary"><?= $c['c'] ?></span></li><?php endwhile; ?></ul><div class="card-body"><p class="mb-1">Present Today (<?= $today ?>): <b><?= $present_today ?></b></p><a href="add_student.php" class="btn btn-success w-100">+ Add Student</a><a href="attendance.php" class="btn btn-warning w-100 mt-2">Mark Attendance Today</a></div></div></div>
</div>
<?php include "footer.php"; ?>
