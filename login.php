<?php
session_start(); require_once __DIR__.'/includes/db.php';
if(isset($_SESSION['user_id'])){header("Location: dashboard.php");exit;}
$msg='';
if(isset($_POST['login'])){
 $email=trim($_POST['email']??'');$password=$_POST['password']??'';
 $st=mysqli_prepare($conn,"SELECT * FROM users WHERE email=? LIMIT 1");mysqli_stmt_bind_param($st,"s",$email);mysqli_stmt_execute($st);$r=mysqli_stmt_get_result($st);$u=mysqli_fetch_assoc($r);
 if($u && (password_verify($password,$u['password']) || md5($password)===$u['password'])){
  $_SESSION['user_id']=$u['id'];$_SESSION['fullname']=$u['fullname'];$_SESSION['email']=$u['email'];header("Location: dashboard.php");exit;
 }$msg='Invalid email or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Star Bus</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="auth"><div class="auth-image"></div><div class="auth-box"><div class="auth-logo">⭐ Star Bus</div><h1>Welcome Back</h1><p class="muted">Login to manage your bus bookings.</p><?php if($msg):?><div class="alert error"><?=htmlspecialchars($msg)?></div><?php endif;?><form method="POST"><div class="field"><label>Email</label><input class="input" type="email" name="email" required></div><div class="field"><label>Password</label><input class="input" type="password" name="password" required></div><button class="btn" name="login">Login to Star Bus</button></form><p>New user? <a style="color:#d90429;font-weight:800" href="register.php">Create Account</a></p><a class="muted" href="index.php">← Back to Home</a></div></div></body></html>