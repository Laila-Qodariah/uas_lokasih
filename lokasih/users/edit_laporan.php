<?php
session_start();
include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data lama
$query = mysqli_query($conn, "SELECT * FROM laporan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];

    // Update hanya lokasi dan deskripsi
    $update = mysqli_query($conn, "UPDATE laporan SET lokasi='$lokasi', deskripsi='$deskripsi' WHERE id='$id'");
    
    if($update){
        echo "<script>alert('Laporan berhasil diupdate!'); window.location='laporan_saya.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#C1E5FB] p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg">
        <h2 class="text-2xl font-bold text-[#042C8F] mb-6">Edit Laporan</h2>
        <form method="POST">
            <div class="mb-4">
                <label class="block font-semibold mb-2">Lokasi</label>
                <input type="text" name="lokasi" value="<?php echo $data['lokasi']; ?>" class="w-full p-3 border rounded-xl" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="w-full p-3 border rounded-xl" required><?php echo $data['deskripsi']; ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-semibold mb-2 text-gray-500 text-sm">Status</label>
                    <input type="text" value="<?php echo $data['status_pekerjaan']; ?>" class="w-full p-3 border rounded-xl bg-gray-100 text-gray-600" disabled>
                </div>
                <div>
                    <label class="block font-semibold mb-2 text-gray-500 text-sm">Tanggal</label>
                    <input type="text" value="<?php echo $data['tanggal']; ?>" class="w-full p-3 border rounded-xl bg-gray-100 text-gray-600" disabled>
                </div>
            </div>

            <button type="submit" name="update" class="bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white px-6 py-3 rounded-xl w-full font-bold">
                Simpan Perubahan
            </button>
            <a href="laporan_saya.php" class="block text-center mt-4 text-gray-500 hover:text-gray-800">Kembali</a>
        </form>
    </div>
</body>
</html>