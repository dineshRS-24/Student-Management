<?php // delete_student.php
include "db.php"; $id=$_GET['id']; $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT photo FROM students WHERE id=$id")); if($r['photo']!='default.png' && file_exists("uploads/".$r['photo'])) unlink("uploads/".$r['photo']); mysqli_query($conn,"DELETE FROM students WHERE id=$id"); header("Location: students.php?msg=Deleted"); ?>
