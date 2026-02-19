<?php

// MySQL PDO (กรณี Web Serve./DB Serve. อยู่คนละเครื่อง)
$host = "82.25.121.181";
$username = "u231198616_dti268";
$password = "Dti028074500";
$dbname = "u231198616_dti268_db";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";


try{
  $conn = new PDO($dsn, $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  echo "Connected successfully";
}catch(PDOException $e){
  echo "Connection failed: ". $e->getMessage();
}