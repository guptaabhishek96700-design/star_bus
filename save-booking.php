<?php
session_start();require_once __DIR__.'/includes/db.php';
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit;}
$user_id=(int)$_SESSION['user_id'];$bus_id=(int)($_POST['bus_id']??0);$date=trim($_POST['journey_date']??'');$seats=max(1,min(6,(int)($_POST['seats']??1)));
$names=$_POST['passenger_name']??[];$ages=$_POST['passenger_age']??[];$genders=$_POST['passenger_gender']??[];$amount=(float)($_POST['amount']??0);
if(!$bus_id||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||count($names)<$seats){die("Invalid booking data. <a href='search.php'>Go back</a>");}
$st=mysqli_prepare($conn,"SELECT fare FROM buses WHERE id=?");mysqli_stmt_bind_param($st,"i",$bus_id);mysqli_stmt_execute($st);$r=mysqli_stmt_get_result($st);$bus=mysqli_fetch_assoc($r);if(!$bus)die("Bus not found.");
$amount=(float)$bus['fare']*$seats;$details=[];
for($i=0;$i<$seats;$i++)$details[]=['name'=>trim($names[$i]??''),'age'=>(int)($ages[$i]??0),'gender'=>trim($genders[$i]??'')];
$seat_no=implode(',',range(1,$seats));$pass=json_encode($details,JSON_UNESCAPED_UNICODE);$pnr='SB'.date('ymdHis').strtoupper(bin2hex(random_bytes(2)));
$st=mysqli_prepare($conn,"INSERT INTO bookings(user_id,bus_id,pnr,journey_date,seat_no,passenger_details,amount,status) VALUES(?,?,?,?,?,?,?,'Pending Payment')");
mysqli_stmt_bind_param($st,"iissssd",$user_id,$bus_id,$pnr,$date,$seat_no,$pass,$amount);
if(!mysqli_stmt_execute($st)){die("Could not save booking: ".mysqli_error($conn));}
header("Location: payment.php?id=".mysqli_insert_id($conn));exit;
?>