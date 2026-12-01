<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_luthfi";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}
?>