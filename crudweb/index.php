<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Web Syamraya</title>
    <link rel="stylesheet" href="layout.css">
</head>
<body>
<div class="container">
    <h2>Data Master Siswa</h2>
    <a href="tambah.php" class="btn btn-add">+ Tambah Data</a>
    <table>
        <tr>
            <th>Foto</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM crud_siswa ORDER BY id DESC");
        while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><img src="uploads/<?php echo $d['foto']; ?>" class="thumb"></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nis']; ?></td>
                <td><?php echo $d['kelas']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php 
        }
        ?>
    </table>
</div>
</body>
</html>