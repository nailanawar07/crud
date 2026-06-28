<?php 
$host = "localhost";
$user = "root";
$password = "";
$database = "latihan";

$mysqli = mysqli_connect($host, $user, $password, $database);

if(!$mysqli) {
    die ("koneksi gagal : " . mysqli_connect_error());
}
?>