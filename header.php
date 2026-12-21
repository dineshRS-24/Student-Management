<?php
include "db.php";
if(!isset($_SESSION['user_id']) || $login_user === null){
    // If session exists but user not found in DB (deleted / wrong id), logout cleanly
    session_destroy();
    header("Location: login.php");
    exit;
}
// SAFE - Now $login_user is guaranteed not null
$u_name = $login_user['name'] ?? 'User';
$u_email = $login_user['email'] ?? '';
$u_role = $login_user['role'] ?? 'Teacher';
$u_photo = $login_user['photo'] ?? 'default.png';

$user_photo = (!empty($u_photo) && $u_photo != 'default.png' && file_exists("uploads/".$u_photo)) 
    ? "uploads/".$u_photo 
    : "https://ui-avatars.com/api/?name=".urlencode($u_name)."&background=198754&color=fff";
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Govt School</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>*{border-radius:0!important} .top-photo{width:38px;height:38px;object-fit:cover;border-radius:50%!important;border:2px solid #fff} .nav-link{color:#fff!important}</style></head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow"><div class="container-fluid">
<a class="navbar-brand fw-bold" href="index.php">🏫 Govt Hr Sec School</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="students.php"><i class="bi bi-people"></i> Students</a></li>
<li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-calendar-check"></i> Attendance</a></li>
<li class="nav-item"><a class="nav-link" href="attendance_report.php"><i class="bi bi-file-text"></i> Report</a></li>
</ul>
<div class="dropdown"><a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown"><img src="<?= $user_photo ?>" class="top-photo me-2"><span class="d-none d-md-block text-start" style="line-height:1.1;"><b><?= htmlspecialchars($login_user['name']) ?></b><br><small class="text-warning"><?= $login_user['role'] ?> • <?= htmlspecialchars($login_user['email']) ?></small></span></a>
<ul class="dropdown-menu dropdown-menu-end shadow"><li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> My Profile</a></li><li><a class="dropdown-item" href="profile.php"><i class="bi bi-camera"></i> Change Photo</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li></ul></div>
</div></div></nav><div class="container-fluid py-3">
