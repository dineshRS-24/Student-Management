<?php // add_student.php - With Group Toggle JS like before, Bootstrap version
include "header.php"; if(!is_dir("uploads")) mkdir("uploads",0777,true); $msg="";
if(isset($_POST['save'])){
  $photo='default.png';
  if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){ $ext=strtolower(pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION)); if(in_array($ext,['jpg','jpeg','png','webp'])){ $photo=$_POST['admission_no'].'_'.time().'.'.$ext; move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo); } }
  $class=$_POST['class_name']; $group=($class=='11th'||$class=='12th')?$_POST['group_name']:'';
  $sql="INSERT INTO students (admission_no,emis_no,student_name,father_name,mother_name,dob,gender,community,blood_group,phone,address,class_name,section,medium,group_name,photo,admission_date) VALUES ('".mysqli_real_escape_string($conn,$_POST['admission_no'])."','".mysqli_real_escape_string($conn,$_POST['emis_no'])."','".mysqli_real_escape_string($conn,$_POST['student_name'])."','".mysqli_real_escape_string($conn,$_POST['father_name'])."','".mysqli_real_escape_string($conn,$_POST['mother_name'])."','$_POST[dob]','$_POST[gender]','$_POST[community]','$_POST[blood_group]','$_POST[phone]','".mysqli_real_escape_string($conn,$_POST['address'])."','$class','$_POST[section]','$_POST[medium]','$group','$photo','$_POST[admission_date]')";
  if(mysqli_query($conn,$sql)){ header("Location: students.php?msg=Student Added"); exit; } else $msg="Error: ".mysqli_error($conn);
}
?>
<div class="card shadow"><div class="card-header bg-primary text-white"><h5 class="mb-0">Add New Student - 1st to 12th</h5></div><div class="card-body">
<?php if($msg) echo "<div class='alert alert-danger'>$msg</div>"; ?>
<form method="POST" enctype="multipart/form-data"><div class="row g-3">
<div class="col-md-4"><label>Admission No *</label><input name="admission_no" class="form-control" placeholder="ADM2026-001" required></div>
<div class="col-md-4"><label>EMIS No *</label><input name="emis_no" class="form-control" required></div>
<div class="col-md-4"><label>Student Name *</label><input name="student_name" class="form-control" required></div>
<div class="col-md-4"><label>Father Name</label><input name="father_name" class="form-control"></div>
<div class="col-md-4"><label>Mother Name</label><input name="mother_name" class="form-control"></div>
<div class="col-md-4"><label>DOB</label><input type="date" name="dob" class="form-control"></div>
<div class="col-md-3"><label>Gender</label><select name="gender" class="form-select"><option>Male</option><option>Female</option><option>Other</option></select></div>
<div class="col-md-3"><label>Community</label><select name="community" class="form-select"><option>BC</option><option>MBC</option><option>SC</option><option>ST</option><option>OC</option></select></div>
<div class="col-md-3"><label>Blood Group</label><select name="blood_group" class="form-select"><option>O+</option><option>O-</option><option>A+</option><option>A-</option><option>B+</option><option>B-</option><option>AB+</option><option>AB-</option></select></div>
<div class="col-md-3"><label>Phone</label><input name="phone" class="form-control"></div>
<div class="col-md-12"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
<hr><h6 class="text-primary">Class Details</h6>
<div class="col-md-3"><label>Class *</label><select name="class_name" id="class_name" class="form-select" onchange="toggleGroup()" required><option value="">Select Class</option><?php foreach(['1st','2nd','3rd','4th','5th','6th','7th','8th','9th','10th','11th','12th'] as $c) echo "<option>$c</option>"; ?></select></div>
<div class="col-md-3"><label>Section</label><select name="section" class="form-select"><option>A</option><option>B</option><option>C</option><option>D</option></select></div>
<div class="col-md-3"><label>Medium</label><select name="medium" class="form-select"><option>Tamil</option><option>English</option></select></div>
<div class="col-md-3" id="group_div" style="display:none;"><label>Group (11th/12th Only)</label><select name="group_name" class="form-select"><option>Bio-Maths</option><option>Computer-Maths</option><option>Commerce</option><option>Arts</option></select></div>
<div class="col-md-4"><label>Admission Date</label><input type="date" name="admission_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
<div class="col-md-4"><label>Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
<div class="col-12"><button name="save" class="btn btn-primary px-4">Save Student</button> <a href="students.php" class="btn btn-secondary">Cancel</a></div>
</div></form></div></div>
<script>function toggleGroup(){ var c=document.getElementById('class_name').value; document.getElementById('group_div').style.display=(c=='11th'||c=='12th')?'block':'none'; }</script>
<?php include "footer.php"; ?>
