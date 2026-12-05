<?php
session_start();require_once __DIR__.'/includes/db.php';
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit;}
$id=(int)($_POST['booking_id']??0);$method=trim($_POST['payment_method']??'');$uid=(int)$_SESSION['user_id'];
if(!$id||$method==='')die("Invalid payment request.");
$st=mysqli_prepare($conn,"UPDATE bookings SET status='Confirmed',payment_method=? WHERE id=? AND user_id=?");mysqli_stmt_bind_param($st,"sii",$method,$id,$uid);mysqli_stmt_execute($st);
header("Location: ticket.php?id=".$id);exit;
?>