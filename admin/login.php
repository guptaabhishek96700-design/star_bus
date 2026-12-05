<?php
session_start();
require_once __DIR__.'/../includes/db.php';
if(!empty($_SESSION['admin_logged_in'])){ header('Location: index.php'); exit; }
$msg='';
if(isset($_POST['login'])){
  $email=trim($_POST['email']??''); $password=$_POST['password']??'';
  if($email==='admin@starbus.com' && $password==='admin123'){
    session_regenerate_id(true); $_SESSION['admin_logged_in']=true; $_SESSION['admin_email']=$email;
    header('Location: index.php'); exit;
  }
  $msg='Invalid admin email or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Star Bus</title><style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#f4f6f9;display:flex;align-items:center;justify-content:center;min-height:100vh}.box{width:390px;background:#fff;padding:32px;border-radius:18px;box-shadow:0 15px 45px #0002}.logo{font-size:26px;font-weight:800;color:#d90429;margin-bottom:8px}.muted{color:#667085}.field{margin:18px 0}.field label{display:block;font-weight:700;margin-bottom:7px}.input{width:100%;padding:13px;border:1px solid #d0d5dd;border-radius:10px;font-size:15px}.btn{width:100%;border:0;background:#d90429;color:#fff;padding:13px;border-radius:10px;font-weight:800;font-size:15px;cursor:pointer}.alert{padding:12px;border-radius:9px;background:#ffe5e5;color:#b42318;margin:15px 0}.hint{margin-top:18px;background:#f8fafc;padding:12px;border-radius:10px;font-size:13px}</style></head><body><div class="box"><div class="logo">⭐ Star Bus</div><h1>Admin Login</h1><p class="muted">Manage users, buses, bookings and support.</p><?php if($msg):?><div class="alert"><?=htmlspecialchars($msg)?></div><?php endif;?><form method="post"><div class="field"><label>Email</label><input class="input" type="email" name="email" required></div><div class="field"><label>Password</label><input class="input" type="password" name="password" required></div><button class="btn" name="login">Login as Admin</button></form><div class="hint"><b>Default Admin</b><br>Email: admin@starbus.com<br>Password: admin123</div><p><a href="../index.php">← Back to website</a></p></div></body></html>
