<?php
session_start();
include '../config/koneksi.php'; // Koneksi harus dipanggil paling pertama

if(!isset($_SESSION['login_user'])){
    header('Location: ../login_user.php');
    exit;
}

$nama = $_SESSION['nama_user'];

// 1. Ambil data statistik untuk dashboard
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan WHERE nama_pelapor='$nama'"));
$diproses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan WHERE nama_pelapor='$nama' AND status_pekerjaan='Diproses'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan WHERE nama_pelapor='$nama' AND status_pekerjaan='Selesai'"));

// 2. Query untuk mengecek jumlah laporan (untuk logika tampil/sembunyi tabel)
$query_cek = mysqli_query($conn, "SELECT * FROM laporan WHERE nama_pelapor='$nama'");
$cek_laporan = mysqli_num_rows($query_cek);

// 3. Query untuk mengambil 3 data terbaru
$laporan_terbaru = mysqli_query($conn, "SELECT * FROM laporan 
                                       WHERE nama_pelapor='$nama' 
                                       ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#C1E5FB] min-h-screen pb-10">

<div class="sticky top-0 z-50 px-10 py-4 flex justify-between items-center bg-[#042C8F] shadow-lg">
    <a href="index.php" class="text-3xl font-black text-white hover:opacity-80">♻ Lokasih</a>
    
    <div class="flex gap-3">
        <a href="../index_login.php" class="bg-[#4891E7] text-white px-5 py-2 rounded-xl font-semibold">Dashboard</a>
        <a href="laporan_saya.php" class="bg-[#4891E7] text-white px-5 py-2 rounded-xl">Laporan Saya</a>
        <a href="tracking.php" class="bg-[#86D0FD] text-[#042C8F] px-5 py-2 rounded-xl font-semibold">Tracking</a>
        <a href="logout.php" class="bg-red-500 text-white px-5 py-2 rounded-xl">Logout</a>
    </div>
</div>

<div class="p-10">
    <h2 class="text-4xl font-bold text-[#042C8F] mb-10">Halo, <?php echo $_SESSION['nama_user']; ?></h2>
    
    <div class="grid grid-cols-3 gap-8">
        <div class="bg-[#E8F957] p-8 rounded-3xl shadow-2xl">
            <h2 class="text-2xl font-bold text-[#042C8F]">Total Laporan</h2>
            <p class="text-6xl font-bold text-[#042C8F] mt-5"><?php echo $total; ?></p>
        </div>
        <div class="bg-[#86D0FD] p-8 rounded-3xl shadow-2xl">
            <h2 class="text-2xl font-bold text-[#042C8F]">Diproses</h2>
            <p class="text-6xl font-bold text-[#042C8F] mt-5"><?php echo $diproses; ?></p>
        </div>
        <div class="bg-[#BBE11A] p-8 rounded-3xl shadow-2xl">
            <h2 class="text-2xl font-bold text-[#042C8F]">Selesai</h2>
            <p class="text-6xl font-bold text-[#042C8F] mt-5"><?php echo $selesai; ?></p>
        </div>
    </div>

    <div class="mt-10 bg-white p-8 rounded-3xl shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-[#042C8F]">Laporan Terbaru</h3>
            <?php if($cek_laporan > 0) { ?>
                <a href="laporan_saya.php" class="text-blue-500 font-semibold hover:underline">Lihat Semua</a>
            <?php } ?>
        </div>

        <?php if($cek_laporan > 0) { ?>
            <div class="overflow-x-auto">
                <table class="w-full text-center">
                    <thead>
                        <tr class="text-gray-500 border-b-2 border-gray-100">
                            <th class="p-4">No</th>
                            <th class="p-4">Lokasi</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($laporan_terbaru)) { 
                        ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="p-4"><?php echo $no++; ?></td>
                            <td class="p-4 font-semibold text-[#042C8F]"><?php echo $row['lokasi']; ?></td>
                            <td class="p-4">
                                <span class="px-4 py-1.5 rounded-full text-sm font-bold 
                                <?php 
                                    if($row['status_pekerjaan'] == 'Menunggu') echo 'bg-yellow-100 text-yellow-600';
                                    elseif($row['status_pekerjaan'] == 'Diproses') echo 'bg-blue-100 text-blue-600';
                                    else echo 'bg-green-100 text-green-600';
                                ?>">
                                    <?php echo $row['status_pekerjaan']; ?>
                                </span>
                            </td>
                            <td class="p-4 text-gray-500"><?php echo $row['tanggal']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="text-center py-10 border-2 border-dashed border-gray-200 rounded-3xl">
                <p class="text-gray-500 mb-4">Anda belum memiliki laporan apapun.</p>
                <a href="../warga/lapor.php" class="inline-block bg-[#BBE11A] text-[#042C8F] px-6 py-2 rounded-xl font-bold hover:scale-105 transition duration-300">
                    Buat Laporan Pertama
                </a>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>