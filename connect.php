<?php

$servername = "np03cy4a250110";
$username = "np03cy4a250110";
$password = "skcj5eTycQtGWf";
$dbname = "np03cy4a250110";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO $servername = "np03cy4a250110";
$username = "np03cy4a250110";
$password = "skcj5eTycQtGWf";
$dbname = "np03cy4a250110"; mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>