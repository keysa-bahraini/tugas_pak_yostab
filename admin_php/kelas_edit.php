<?php
include "../koneksi.php";

// Cek apakah ada ID kelas di URL
if (!isset($_GET['id'])) {
    header("Location: index.php?page=kelas");
    exit;
}

$id = $_GET['id'];

// Ambil data kelas berdasarkan ID
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas=$id"));

// Proses update data
if (isset($_POST['update'])) {
    $nama_kelas  = $_POST['nama_kelas'];
    $id_jurusan  = $_POST['id_jurusan'];
    $id_guru     = $_POST['id_guru'];

    mysqli_query($koneksi, "UPDATE kelas SET 
        nama_kelas='$nama_kelas',
        id_jurusan='$id_jurusan',
        id_guru='$id_guru'
        WHERE id_kelas=$id");

    header("Location: index.php?page=kelas&pesan=edit");
    exit;
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2 class="mb-4">Edit Data Kelas</h2>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" value="<?= $data['nama_kelas'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="id_jurusan" class="form-control" required>
                <option value="">-- Pilih Jurusan --</option>
                <?php
                $qJurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
                while ($jurusan = mysqli_fetch_assoc($qJurusan)) {
                    $selected = ($jurusan['id_jurusan'] == $data['id_jurusan']) ? "selected" : "";
                    echo "<option value='{$jurusan['id_jurusan']}' $selected>{$jurusan['nama_jurusan']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Guru</label>
            <select name="id_guru" class="form-control" required>
                <option value="">-- Guru --</option>
                <?php
                $qGuru = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
                while ($guru = mysqli_fetch_assoc($qGuru)) {
                    $selected = ($guru['id_guru'] == $data['id_guru']) ? "selected" : "";
                    echo "<option value='{$guru['id_guru']}' $selected>{$guru['nama_guru']}</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="index.php?page=kelas" class="btn btn-secondary">Kembali</a>
    </form>
</div>