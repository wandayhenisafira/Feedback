<?php
$host = "localhost";
$user = "root";
$pass = "";
$db ="feedback";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn){
    die ("koneksi gagal:".mysqli_connet_error());
}
?>