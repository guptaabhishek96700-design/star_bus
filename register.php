<?php
session_start(); require_once __DIR__.'/includes/db.php';
$msg='';$type='error';
if(isset($_POST['register'])){
  $name=trim($_POST['fullname']??'');$email=trim($_POST['email']??'');$mobile=trim($_POST['mobile']??'');$password=$_POST['password']??'';
  if($name===''||$email===''||$mobile===''||strlen($password)<6){$msg='Please fill all fields. Password must be at least 6 characters.';}
  else{
    $st=mysqli_prepare($conn,"SELECT id FROM users WHERE email=?");mysqli_stmt_bind_param($st,"s",$email);mysqli_stmt_execute($st);$r=mysqli_stmt_get_result($st);
    if(mysqli_num_rows($r)>0){$msg='Email already exists. Please login.';}
    else{$hash=password_hash($password,PASSWORD_DEFAULT);$st=mysqli_prepare($conn,"INSERT INTO users(fullname,email,mobile,password) VALUES(?,?,?,?)");mysqli_stmt_bind_param($st,"ssss",$name,$email,$mobile,$hash);
      if(mysqli_stmt_execute($st)){$msg='Registration successful! You can login now.';$type='success';}else{$msg='Registration failed: '.mysqli_error($conn);}
    }
  }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register | Star Bus</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="auth"><div class="auth-image"></div><div class="auth-box"><div class="auth-logo">⭐ Star Bus</div><h1>Create Account</h1><p class="muted">Register to start booking your bus tickets.</p><?php if($msg):?><div class="alert <?=$type?>"><?=htmlspecialchars($msg)?></div><?php endif;?><form method="POST"><div class="field"><label>Full Name</label><input class="input" name="fullname" required></div><div class="field"><label>Email</label><input class="input" type="email" name="email" required></div><div class="field"><label>Mobile Number</label><input class="input" name="mobile" required></div><div class="field"><label>Password</label><input class="input" type="password" name="password" minlength="6" required></div><button class="btn" name="register">Create Account</button></form><p>Already have an account? <a style="color:#d90429;font-weight:800" href="login.php">Login</a></p><a class="muted" href="index.php">← Back to Home</a></div></div></body></html>