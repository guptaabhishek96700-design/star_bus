<?php
session_start();require_once __DIR__.'/includes/db.php';if(!isset($_SESSION['user_id'])){header("Location: login.php");exit;}
$id=(int)($_GET['id']??0);$uid=(int)$_SESSION['user_id'];$st=mysqli_prepare($conn,"UPDATE bookings SET status='Cancelled' WHERE id=? AND user_id=?");mysqli_stmt_bind_param($st,"ii",$id,$uid);mysqli_stmt_execute($st);header("Location: my-bookings.php");exit;
?>