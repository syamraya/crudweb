<?php 
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT foto FROM crud_siswa WHERE id='$id'");
$data = mysqli_fetch_array($query);

// Hapus file gambar di folder uploads
if(file_exists("uploads/".$data['foto'])){
    unlink("uploads/".$data['foto']);
}

mysqli_query($conn, "DELETE FROM crud_siswa WHERE id='$id'");
header("location:index.php");
?>