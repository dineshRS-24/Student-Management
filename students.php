<?php // students.php
include "header.php";
$class=$_GET['class']??''; $group=$_GET['group']??''; $section=$_GET['section']??''; $search=$_GET['search']??'';
$where="WHERE 1=1";
if($class) $where.=" AND class_name='$class'";
if($group) $where.=" AND group_name='$group'";
if($section) $where.=" AND section='$section'";
if($search) $where.=" AND (student_name LIKE '%$search%' OR admission_no LIKE '%$search%' OR emis_no LIKE '%$search%')";
$res=mysqli_query($conn,"SELECT * FROM students $where ORDER BY class_name, student_name");
?>
<div class="card shadow"><div class="card-header d-flex justify-content-between flex-wrap gap-2"><b>All Students (<?= mysqli_num_rows($res) ?>)</b><div><a href="add_student.php" class="btn btn-primary btn-sm">+ Add Student</a> <a href="export.php" class="btn btn-success btn-sm">Export Excel</a></div></div>
<div class="card-body"><form method="GET" class="row g-2 mb-3"><div class="col-md-2"><select name="class" class="form-select"><option value="">All Class</option><?php foreach(['1st','2nd','3rd','4th','5th','6th','7th','8th','9th','10th','11th','12th'] as $c) echo "<option ".($class==$c?'selected':'').">$c</option>"; ?></select></div><div class="col-md-2"><select name="group" class="form-select"><option value="">All Groups</option><option <?= $group=='Bio-Maths'?'selected':'' ?>>Bio-Maths</option><option <?= $group=='Computer-Maths'?'selected':'' ?>>Computer-Maths</option><option <?= $group=='Commerce'?'selected':'' ?>>Commerce</option></select></div><div class="col-md-1"><select name="section" class="form-select"><option value="">Sec</option><option <?= $section=='A'?'selected':'' ?>>A</option><option <?= $section=='B'?'selected':'' ?>>B</option><option <?= $section=='C'?'selected':'' ?>>C</option></select></div><div class="col-md-4"><input name="search" class="form-control" placeholder="Search Name / Admission / EMIS" value="<?= htmlspecialchars($search) ?>"></div><div class="col-md-1"><button class="btn btn-dark w-100">Filter</button></div><div class="col-md-2"><a href="students.php" class="btn btn-outline-secondary w-100">Reset</a></div></form>
<div class="table-responsive"><table class="table table-hover table-striped align-middle"><thead class="table-dark"><tr><th>Photo</th><th>Student</th><th>Class</th><th>Group</th><th>Parent / Phone</th><th>Action</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($res)): ?><tr>
<td><?php if($r['photo']!='default.png' && file_exists("uploads/".$r['photo'])): ?><img src="uploads/<?= $r['photo'] ?>" style="width:50px;height:50px;object-fit:cover;border-radius:50%;"><?php else: ?><div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width:50px;height:50px;border-radius:50%;font-weight:bold;"><?= strtoupper(substr($r['student_name'],0,1)) ?></div><?php endif; ?></td>
<td><b><?= htmlspecialchars($r['student_name']) ?></b><br><small><?= $r['admission_no'] ?> | EMIS: <?= $r['emis_no'] ?><br><?= $r['gender'] ?> | <?= $r['community'] ?></small></td>
<td><span class="badge bg-primary"><?= $r['class_name'] ?> - <?= $r['section'] ?></span><br><small><?= $r['medium'] ?> Medium</small></td>
<td><?= $r['group_name'] ? '<span class="badge bg-success">'.$r['group_name'].'</span>' : '-' ?></td>
<td><small><?= htmlspecialchars($r['father_name']) ?><br><?= $r['phone'] ?></small></td>
<td><div class="btn-group btn-group-sm flex-wrap"><a href="view_student.php?id=<?= $r['id'] ?>" class="btn btn-info">View</a><a href="id_card.php?student_id=<?= $r['id'] ?>" target="_blank" class="btn btn-dark">🪪 ID</a><a href="add_marks.php?student_id=<?= $r['id'] ?>" class="btn btn-success">Marks</a><a href="edit_student.php?id=<?= $r['id'] ?>" class="btn btn-warning">Edit</a><a href="delete_student.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger">Delete</a></div></td>
</tr><?php endwhile; ?></tbody></table></div></div></div>
<?php include "footer.php"; ?>
