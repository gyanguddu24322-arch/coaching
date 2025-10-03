<?php
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$database = "coaching";
$conn = new mysqli($servername, $dbuser, $dbpass, $database);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
