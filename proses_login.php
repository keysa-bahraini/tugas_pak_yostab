<?php 
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM pegawai WHERE username='$username' AND password='$password'";
$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Query Gagal: " . mysqli_error($koneksi));
}

$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);

    $_SESSION['nama_pegawai'] = $data['nama_pegawai'];
    $_SESSION['login'] = true;

    header('Location: spp.php');
    exit;

} else {
    echo "<script>
    alert('username atau password salah!!!');
    window.location.href='login.php';
    </script>";
}

?>