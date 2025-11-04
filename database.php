<?php

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "ferry_reservation";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
