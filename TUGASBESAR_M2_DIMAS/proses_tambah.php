<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$jenis  = $_POST['jenis'];
$kategori = $_POST['kategori'];
$panjang  = $_POST['panjang'];
$lebar    = $_POST['lebar'];
$status = $_POST['status'];


$query = "INSERT INTO lapangan (nama, jenis, kategori, panjang, lebar, status) 
          VALUES ('$nama', '$jenis', '$kategori', '$panjang', '$lebar', '$status')";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php");
    exit();
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>