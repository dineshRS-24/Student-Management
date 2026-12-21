<?php
include "db.php";
if(isset($_SESSION['user_id']) && $login_user !== null){ header("Location: index.php"); exit; }
if(!is_dir("uploads")) mkdir("uploads",0777,true);
$err = "";

if(isset($_POST['register'])){
  $name = mysqli_real_escape_string($conn, trim($_POST['name']));
  $email = mysqli_real_escape_string($conn, trim($_POST['email']));
  $pass = $_POST['password'];
  $cpass = $_POST['confirm_password'];
  $role = $_POST['role'] ?? 'Admin';

  if(empty($name) || empty($email) || empty($pass)){ $err = "All fields required!"; }
  elseif($pass != $cpass){ $err = "Password and Confirm Password do not match!"; }
  elseif(strlen($pass) < 6){ $err = "Password must be min 6 characters!"; }
  else {
    $chk = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($chk) > 0){
        $err = "Email already registered! <a href='login.php'>Login Here</a>";
    } else {
        $photo = 'default.png';
        if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if(in_array($ext,['jpg','jpeg','png','webp'])){
                $photo = 'user_'.time().'.'.$ext;
                move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$photo);
            }
        }
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name,email,password,photo,role) VALUES ('$name','$email','$hash','$photo','$role')";
        if(mysqli_query($conn, $sql)){
            $new_id = mysqli_insert_id($conn);
            // FORCE SESSION + RE-FETCH TO CONFIRM
            $_SESSION['user_id'] = $new_id;
            $_SESSION['role'] = $role;
            // Debug: If new_id is 0, insert failed
            header("Location: index.php?msg=Welcome $name, Account Created!");
            exit;
        } else {
            $err = "DB Error: ".mysqli_error($conn);
        }
    }
  }
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register - Govt School</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:linear-gradient(135deg,#198754,#0d6efd);min-height:100vh;display:flex;align-items:center;padding:20px 0}</style></head>
<body><div class="container"><div class="row justify-content-center"><div class="col-md-5"><div class="card shadow"><div class="card-body p-4 text-center"><h3>🏫 Govt School</h3><p class="text-muted">Create Account</p>
<?php if($err) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="POST" enctype="multipart/form-data">
<input name="name" class="form-control mb-2" placeholder="Full Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
<select name="role" class="form-select mb-2"><option value="Admin">Admin / Head Master</option><option value="Teacher">Teacher</option></select>
<input type="file" name="photo" class="form-control mb-2" accept="image/*">
<input type="password" name="password" class="form-control mb-2" placeholder="Password (min 6)" required>
<input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>
<button name="register" class="btn btn-success w-100">Create Account</button></form>
<p class="mt-3">Already have? <a href="login.php">Login</a></p></div></div></div></div></div></body></html>
