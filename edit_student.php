<?php // edit_student.php - Same as add but UPDATE - Copy add_student.php pattern
include "header.php"; $id=$_GET['id']??0; $stu=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id=$id")); if(!$stu){ echo "<div class='alert alert-danger'>Not found</div>"; include "footer.php"; exit; }
if(isset($_POST['update'])){
  $new_photo=$stu['photo'];
  if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){ $ext=strtolower(pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION)); $new_photo=$_POST['admission_no'].'_'.time().'.'.$ext; move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$new_photo); if($stu['photo']!='default.png' && file_exists("uploads/".$stu['photo'])) unlink("uploads/".$stu['photo']); }
  $class=$_POST['class_name']; $group=($class=='11th'||$class=='12th')?$_POST['group_name']:'';
  mysqli_query($conn,"UPDATE students SET admission_no='$_POST[admission_no]', emis_no='$_POST[emis_no]', student_name='".mysqli_real_escape_string($conn,$_POST['student_name'])."', father_name='".mysqli_real_escape_string($conn,$_POST['father_name'])."', mother_name='".mysqli_real_escape_string($conn,$_POST['mother_name'])."', dob='$_POST[dob]', gender='$_POST[gender]', community='$_POST[community]', blood_group='$_POST[blood_group]', phone='$_POST[phone]', address='".mysqli_real_escape_string($conn,$_POST['address'])."', class_name='$class', section='$_POST[section]', medium='$_POST[medium]', group_name='$group', photo='$new_photo', admission_date='$_POST[admission_date]' WHERE id=$id");
  header("Location: students.php?msg=Student Updated"); exit;
}
?>
<div class="card shadow"><div class="card-header bg-warning"><h5 class="mb-0">Edit Student - <?= htmlspecialchars($stu['student_name']) ?> (<?= $stu['admission_no'] ?>)</h5></div><div class="card-body"><form method="POST" enctype="multipart/form-data"><div class="row g-3">
<div class="col-md-4"><label>Admission No</label><input name="admission_no" class="form-control" value="<?= $stu['admission_no'] ?>" required></div>
<div class="col-md-4"><label>EMIS No</label><input name="emis_no" class="form-control" value="<?= $stu['emis_no'] ?>"></div>
<div class="col-md-4"><label>Student Name</label><input name="student_name" class="form-control" value="<?= htmlspecialchars($stu['student_name']) ?>" required></div>
<div class="col-md-4"><label>Father Name</label><input name="father_name" class="form-control" value="<?= htmlspecialchars($stu['father_name']) ?>"></div>
<div class="col-md-4"><label>Mother Name</label><input name="mother_name" class="form-control" value="<?= htmlspecialchars($stu['mother_name']) ?>"></div>
<div class="col-md-4"><label>DOB</label><input type="date" name="dob" class="form-control" value="<?= $stu['dob'] ?>"></div>
<div class="col-md-3"><label>Gender</label><select name="gender" class="form-select"><option <?= $stu['gender']=='Male'?'selected':'' ?>>Male</option><option <?= $stu['gender']=='Female'?'selected':'' ?>>Female</option><option <?= $stu['gender']=='Other'?'selected':'' ?>>Other</option></select></div>
<div class="col-md-3"><label>Community</label><select name="community" class="form-select"><?php foreach(['BC','MBC','SC','ST','OC'] as $c) echo "<option ".($stu['community']==$c?'selected':'').">$c</option>"; ?></select></div>
<div class="col-md-3"><label>Blood Group</label><select name="blood_group" class="form-select"><?php foreach(['O+','O-','A+','A-','B+','B-','AB+','AB-'] as $b) echo "<option ".($stu['blood_group']==$b?'selected':'').">$b</option>"; ?></select></div>
<div class="col-md-3"><label>Phone</label><input name="phone" class="form-control" value="<?= $stu['phone'] ?>"></div>
<div class="col-md-12"><label>Address</label><textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($stu['address']) ?></textarea></div>
<div class="col-md-3"><label>Class</label><select name="class_name" id="class_name" class="form-select" onchange="toggleGroup()"><?php foreach(['1st','2nd','3rd','4th','5th','6th','7th','8th','9th','10th','11th','12th'] as $c) echo "<option ".($stu['class_name']==$c?'selected':'').">$c</option>"; ?></select></div>
<div class="col-md-3"><label>Section</label><select name="section" class="form-select"><?php foreach(['A','B','C','D'] as $s) echo "<option ".($stu['section']==$s?'selected':'').">$s</option>"; ?></select></div>
<div class="col-md-3"><label>Medium</label><select name="medium" class="form-select"><option <?= $stu['medium']=='Tamil'?'selected':'' ?>>Tamil</option><option <?= $stu['medium']=='English'?'selected':'' ?>>English</option></select></div>
<div class="col-md-3" id="group_div" style="display:<?= ($stu['class_name']=='11th'||$stu['class_name']=='12th')?'block':'none' ?>;"><label>Group</label><select name="group_name" class="form-select"><?php foreach(['Bio-Maths','Computer-Maths','Commerce','Arts'] as $g) echo "<option ".($stu['group_name']==$g?'selected':'').">$g</option>"; ?></select></div>
<div class="col-md-4"><label>Admission Date</label><input type="date" name="admission_date" class="form-control" value="<?= $stu['admission_date'] ?>"></div>
<div class="col-md-4"><label>Photo (Leave empty to keep old)</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
<div class="col-md-4 text-center"><?php if($stu['photo']!='default.png' && file_exists("uploads/".$stu['photo'])): ?><img src="uploads/<?= $stu['photo'] ?>" style="width:80px;height:80px;object-fit:cover;border-radius:50%;"><?php endif; ?></div>
<div class="col-12"><button name="update" class="btn btn-warning px-4">Update Student</button> <a href="students.php" class="btn btn-secondary">Cancel</a></div>
</div></form></div></div>
<script>function toggleGroup(){ var c=document.getElementById('class_name').value; document.getElementById('group_div').style.display=(c=='11th'||c=='12th')?'block':'none'; }</script>
<?php include "footer.php"; ?>
