<?php
// db.php - FIXED
if(session_status() == PHP_SESSION_NONE) session_start();
$conn = mysqli_connect("localhost","root","","govt_school");
if(!$conn) die("DB Failed: ".mysqli_connect_error());

$login_user = null;
if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])){
    $uid = (int)$_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE id=$uid");
    if($res && mysqli_num_rows($res) > 0){
        $login_user = mysqli_fetch_assoc($res);
    }
}
?>
