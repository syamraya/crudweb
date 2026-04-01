<?php
$conn = mysqli_connect("localhost", "syamraya_", "syamraya_", "db_sekolah");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>