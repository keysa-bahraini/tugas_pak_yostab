<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 1 Sukawati</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    
    <div class="content">
        <header>
            <h1 class="judul"> RPL-SMK Negeri 1 Sukawati</h1>
        </header>

        <div class="menu">
        <ul>
            <li><a href="index.php?page=home">HOME</a></li>
            <li><a href="index.php?page=guru">GURU</a></li>
            <li><a href="index.php?page=pegawai">PEGAWAI</a></li>
            <li><a href="index.php?page=jurusan">JURUSAN</a></li>
            <li><a href="index.php?page=kelas">KELAS</a></li>
            <li><a href="index.php?page=siswa">SISWA</a></li>
             <li><a href="index.php?page=absensi">ABSENSI</a></li>
            <li><a href="index.php?page=mpk">MPK</a></li>
            <li><a href="index.php?page=jurnal">JURNAL</a></li>
            <li><a href="index.php?page=pembayaran">PEMBAYARAN</a></li>

        </ul>
        </div>

        <div class="badan">
        <?php
        if (isset($_GET['page'])){
            $page = $_GET['page'];
            switch ($page){
                case'home':
                    include "home.php";
                    break;
                case'guru':
                    include "guru.php";
                    break;
                case'pegawai':
                    include "pegawai.php";
                    break;
                case'jurusan':
                    include "jurusan1.php";
                    break;
                case'kelas':
                    include "kelas.php";
                    break;
                case'siswa':
                    include "siswa.php";
                    break;
                     case'mpk':
                    include "mpk.php";
                    break;
                     case'absensi':
                    include "absensi.php";
                    break;
                     case'jurnal':
                    include "jurnal.php";
                    break;
                     case'pembayaran':
                    include "pembayaran.php";
                    break;
                default:
                echo "<center><h3>Maaf, halaman tidak ditemukan</h3><center>";          
            }
        }else{
            include "home.php";
        }
        ?>
        </div>
    </div>
    
</body>
</html>