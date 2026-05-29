<?php
session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../login.php');
}

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM laporan
    WHERE id='$id'"
);

echo "
<script>
    alert('Data berhasil dihapus');
    window.location='laporan.php';
</script>
";
?>