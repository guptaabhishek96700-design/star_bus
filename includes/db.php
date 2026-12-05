<?php
/*
 Star Bus - AUTO DATABASE SETUP
 Just start Apache + MySQL and open http://localhost/starbus_run_ready/
*/
mysqli_report(MYSQLI_REPORT_OFF);

$host="localhost";
$user="root";
$pass="";
$db="starbus";

$conn=mysqli_connect($host,$user,$pass);
if(!$conn){
    die("MySQL connection failed. Please start MySQL in XAMPP. Error: ".mysqli_connect_error());
}
mysqli_set_charset($conn,"utf8mb4");

if(!mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")){
    die("Could not create database: ".mysqli_error($conn));
}
mysqli_select_db($conn,$db);

$tables = [
"CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 fullname VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 mobile VARCHAR(20) DEFAULT '',
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS buses(
 id INT AUTO_INCREMENT PRIMARY KEY,
 bus_name VARCHAR(120) NOT NULL,
 bus_number VARCHAR(50) NOT NULL UNIQUE,
 source VARCHAR(100) NOT NULL,
 destination VARCHAR(100) NOT NULL,
 departure_time VARCHAR(30) DEFAULT '',
 arrival_time VARCHAR(30) DEFAULT '',
 fare DECIMAL(10,2) NOT NULL DEFAULT 0,
 seats INT NOT NULL DEFAULT 40,
 type VARCHAR(60) DEFAULT 'AC Seater',
 image VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS bookings(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 bus_id INT NOT NULL,
 pnr VARCHAR(30) NOT NULL UNIQUE,
 journey_date DATE NOT NULL,
 seat_no VARCHAR(255) NOT NULL,
 passenger_details TEXT,
 amount DECIMAL(10,2) NOT NULL DEFAULT 0,
 status VARCHAR(50) NOT NULL DEFAULT 'Pending Payment',
 payment_method VARCHAR(50) DEFAULT '',
 booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id), INDEX(bus_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(bus_id) REFERENCES buses(id) ON DELETE CASCADE
) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS complaints(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 subject VARCHAR(200) NOT NULL,
 message TEXT NOT NULL,
 status VARCHAR(50) DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB",
"CREATE TABLE IF NOT EXISTS contacts(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB"
];
foreach($tables as $sql){ mysqli_query($conn,$sql); }

$seed = [
["Star Express","SB-101","Delhi","Mumbai","08:00 AM","08:00 PM",899,40,"AC Seater"],
["Star Travels","SB-102","Delhi","Mumbai","09:30 PM","09:00 AM",1099,36,"AC Sleeper"],
["Star Volvo","SB-103","Jaipur","Delhi","07:00 AM","12:00 PM",599,40,"Volvo AC"],
["Star Superfast","SB-104","Mumbai","Pune","06:30 AM","10:30 AM",499,40,"AC Seater"],
["Star Royal","SB-105","Delhi","Jaipur","10:00 AM","04:30 PM",699,40,"AC Sleeper"]
];
$check=mysqli_query($conn,"SELECT COUNT(*) c FROM buses");
$count=$check ? (int)mysqli_fetch_assoc($check)['c'] : 0;
if($count===0){
  $stmt=mysqli_prepare($conn,"INSERT INTO buses(bus_name,bus_number,source,destination,departure_time,arrival_time,fare,seats,type) VALUES(?,?,?,?,?,?,?,?,?)");
  foreach($seed as $b){
    mysqli_stmt_bind_param($stmt,"ssssssdiss",$b[0],$b[1],$b[2],$b[3],$b[4],$b[5],$b[6],$b[7],$b[8]);
    mysqli_stmt_execute($stmt);
  }
}
?>