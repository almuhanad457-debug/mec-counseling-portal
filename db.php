<?php
$host = "sql310.infinityfree.com";
$username = "if0_43672378";
$password = "g54y4kHZTa5Oh7";
$database = "if0_43672378_mec_db";

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die($conn->connect_error);
}

$conn->set_charset("utf8");
?>