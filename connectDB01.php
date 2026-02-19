<?php
// MySQLi (กรณี Web Serve./DB Serve. อยู่ในเครื่องเดี่ยวกัน)
$host = "localhost";
$username = "root";
$password = "";
$dbname = "test_dti_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($host,$username,$password,$dbname);

// ตรวจสอบการเชื่อมต่อ
if($conn->connect_error){
  die("Connection failed: ". $conn->connect_error);
}
 
echo "Connected successfully";