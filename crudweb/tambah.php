<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="layout.css">
</head>
<body>
<div class="container">
    <h2>Input Siswa Baru</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="nis" placeholder="NIS (Nomor Induk)" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
        <label>Foto Profil:</label>
        <input type="file" name="foto" required>
        <button type="submit" name="simpan" class="btn btn-add">Simpan Data</button>
        <a href="index.php" style="margin-left:10px;">Kembali</a>
    </form>
    <?php
    if(isset($_POST['simpan'])){
        $nama = $_POST['nama']; $nis = $_POST['nis']; $kelas = $_POST['kelas'];
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        
        if(move_uploaded_file($tmp, "uploads/".$foto)){
            mysqli_query($conn, "INSERT INTO crud_siswa VALUES('', '$nama', '$nis', '$kelas', '$foto', NULL)");
            echo "<script>alert('Data Berhasil Disimpan'); window.location='index.php';</script>";
        }
    }
    ?>
</div>
</body>
</html>