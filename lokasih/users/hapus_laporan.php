<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil data untuk menghapus file foto dari folder (Opsional tapi disarankan agar storage tidak penuh)
$query = mysqli_query($conn, "SELECT foto FROM laporan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
$file_path = "../assets/uploads/" . $data['foto'];

if(file_exists($file_path)){
    unlink($file_path); // Menghapus file foto dari server
}

// Hapus data dari database
$hapus = mysqli_query($conn, "DELETE FROM laporan WHERE id='$id'");

if($hapus){
    echo "<script>alert('Laporan berhasil dihapus!'); window.location='laporan_saya.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus!'); window.location='laporan_saya.php';</script>";
}
?>