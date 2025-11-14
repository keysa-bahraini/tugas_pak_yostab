<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "info_ssri";


$koneksi = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($koneksi->connect_error) {
    die("koneksi gagal: " .$koneksi->connect_error);
}
?>