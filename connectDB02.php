<?php

// MySQL PDO (กรณี Web Serve./DB Serve. อยู่ในเครื่องเดี่ยวกัน)
$host = "localhost";
$username = "root";
$password = "";
$dbname = "test_dti_db";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

try{
  $conn = new PDO($dsn, $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  echo "Connected successfully";
  }catch(PDOException $e){
  echo "Connection failed: ". $e->getMessage();
}