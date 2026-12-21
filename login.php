<?php // login.php
include "db.php";
if(isset($_POST['login'])){
  $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='".mysqli_real_escape_string($conn,$_POST['email'])."'"));
  if($r && password_verify($_POST['password'], $r['password'])){ $_SESSION['user_id']=$r['id']; header("Location: index.php"); exit; } else $err="Invalid Email / Password";
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - Govt School</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="d-flex align-items-center" style="min-height:100vh;background:linear-gradient(135deg,#198754,#0d6efd)!important"><div class="container"><div class="row justify-content-center"><div class="col-md-4"><div class="card shadow border-0"><div class="card-body p-4 text-center"><h2>🏫 Govt School</h2><p class="text-muted">1st to 12th | Bio | CS | Commerce</p>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="POST"><input name="email" class="form-control mb-2" placeholder="Email" required><input type="password" name="password" class="form-control mb-3" placeholder="Password" required><button name="login" class="btn btn-success w-100 py-2">Login</button></form>
<p class="mt-3 mb-0">No account? <a href="register.php">Register</a></p><small class="text-muted">First time? Register as Admin / Teacher</small></div></div></div></div></div></body></html>
