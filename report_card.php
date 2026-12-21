<?php // report_card.php - Printable
include "db.php"; if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$sid=$_GET['student_id']??0; $exam=$_GET['exam']??'Quarterly'; $stu=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id=$sid")); $marks=mysqli_query($conn,"SELECT * FROM marks WHERE student_id=$sid AND exam_type='$exam'"); $total=0; $max=0;
$photo=(!empty($stu['photo'])&&file_exists("uploads/".$stu['photo']))?"uploads/".$stu['photo']:"https://ui-avatars.com/api/?name=".urlencode($stu['student_name'])."&background=198754&color=fff";
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Report Card - <?= $stu['student_name'] ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>@media print{ .no-print{display:none!important} } body{background:#eee;padding:20px;display:flex;flex-direction:column;align-items:center} .card{width:800px;max-width:100%}</style></head><body>
<div class="no-print mb-3 d-flex gap-2"><button onclick="window.print()" class="btn btn-primary">🖨️ Print Report Card</button><a href="students.php" class="btn btn-secondary">← Back</a><a href="add_marks.php?student_id=<?= $sid ?>" class="btn btn-warning">Edit Marks</a></div>
<div class="card shadow"><div class="card-body text-center"><h3>🏫 GOVT. HR. SEC. SCHOOL - COIMBATORE</h3><p>Report Card - <?= $exam ?> Exam | Academic Year 2026-2027</p><hr>
<div class="d-flex gap-3 align-items-center text-start"><img src="<?= $photo ?>" style="width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid #198754;"><div><b>Name:</b> <?= $stu['student_name'] ?><br><b>Admission No:</b> <?= $stu['admission_no'] ?> | <b>EMIS:</b> <?= $stu['emis_no'] ?></div><div class="ms-auto"><b>Class:</b> <?= $stu['class_name'] ?> - <?= $stu['section'] ?> (<?= $stu['medium'] ?>)<br><b>Group:</b> <?= $stu['group_name'] ?: 'General' ?><br><b>DOB:</b> <?= $stu['dob'] ?></div></div>
<table class="table table-bordered mt-3"><thead class="table-dark"><tr><th>Subject</th><th>Marks</th><th>Result</th></tr></thead><tbody>
<?php while($m=mysqli_fetch_assoc($marks)): $total+=$m['marks_obtained']; $max+=$m['max_marks']; ?><tr><td><?= $m['subject_name'] ?></td><td><?= $m['marks_obtained'] ?> / <?= $m['max_marks'] ?></td><td><?= $m['marks_obtained']>=35?'<span class="badge bg-success">Pass</span>':'<span class="badge bg-danger">Fail</span>' ?></td></tr><?php endwhile; ?>
</tbody></table>
<?php $per=$max?round(($total/$max)*100,2):0; $grade=$per>=90?'A+':($per>=80?'A':($per>=70?'B+':($per>=60?'B':($per>=50?'C':'D')))); ?>
<h4>Total: <?= $total ?> / <?= $max ?> | Percentage: <?= $per ?>% | Grade: <?= $grade ?> | Result: <?= $per>=35?'PASS':'FAIL' ?></h4>
<div class="d-flex justify-content-between mt-5 text-center"><div style="border-top:1px solid #333;padding-top:5px;width:160px;">Class Teacher</div><div style="border-top:1px solid #333;padding-top:5px;width:160px;">Head Master</div><div style="border-top:1px solid #333;padding-top:5px;width:160px;">Parent Sign</div></div>
</div></div></body></html>
