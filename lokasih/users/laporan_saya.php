<?php
session_start();

if(!isset($_SESSION['login_user'])){
    header('Location: ../login_user.php');
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query(
    $conn,
    "SELECT * FROM laporan
    WHERE nama_pelapor='{$_SESSION['nama_user']}'
    ORDER BY id DESC"
);

// KODE DEBUG: Cek apakah query database kamu error atau tidak
if (!$data) {
    die("<div style='color:red;'><b>Query Error:</b> " . mysqli_error($conn) . "</div>");
}

// Hitung jumlah data untuk logika visibilitas
$cek_laporan = mysqli_num_rows($data); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen p-10">

<div class="bg-white/80 backdrop-blur-lg p-8 rounded-3xl shadow-2xl">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-[#042C8F]">Laporan Saya</h1>
            <p class="text-gray-600 mt-2">Kelola laporan sampah liar milik Anda</p>
        </div>
        
        <div class="flex gap-3">
            <?php if($cek_laporan > 0) { ?>
            <a href="../users/lapor.php" class="bg-[#BBE11A] hover:scale-105 duration-300 text-[#042C8F] font-bold px-6 py-3 rounded-2xl">
                + Tambah Laporan
            </a>
            <?php } ?>
            
            <a href="dashboard.php" class="bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white font-bold px-6 py-3 rounded-2xl">
                Dashboard
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <?php if($cek_laporan > 0) { ?>
            <table class="w-full">
                <thead>
                    <tr class="bg-[#042C8F] text-white">
                        <th class="p-4 rounded-l-2xl">No</th>
                        <th>Foto</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while($row = mysqli_fetch_assoc($data)){ 
                        // Menangani jika field status_pekerjaan kosong/null di database agar tidak blank
                        $status = isset($row['status_pekerjaan']) ? $row['status_pekerjaan'] : 'Menunggu';
                    ?>
                    <tr class="text-center border-b hover:bg-[#F5FAFF] duration-200">
                        <td class="p-4"><?php echo $no++; ?></td>
                        <td>
                            <img src="../assets/uploads/<?php echo $row['foto']; ?>" class="w-24 h-24 object-cover rounded-2xl mx-auto shadow-lg">
                        </td>
                        <td class="font-semibold text-[#042C8F]"><?php echo $row['lokasi']; ?></td>
                        <td class="max-w-xs"><?php echo $row['deskripsi']; ?></td>
                        <td>
                            <span class="px-4 py-2 rounded-2xl font-bold 
                            <?php
                            if($status == 'Menunggu'){ echo 'bg-yellow-300 text-[#042C8F]'; } 
                            elseif($status == 'Diproses'){ echo 'bg-blue-300 text-[#042C8F]'; } 
                            else { echo 'bg-green-300 text-[#042C8F]'; }
                            ?>">
                                <?php echo $status; ?>
                            </span>
                        </td>
                        <td><?php echo $row['tanggal']; ?></td>
                        <td>
                            <?php if($status == 'Menunggu'){ ?>
                                <div class="flex justify-center gap-2">
                                    <a href="edit_laporan.php?id=<?php echo $row['id']; ?>" class="bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white px-4 py-2 rounded-xl">Edit</a>
                                    <a href="hapus_laporan.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus laporan?')" class="bg-red-500 hover:bg-red-700 duration-300 text-white px-4 py-2 rounded-xl">Hapus</a>
                                </div>
                            <?php } else { ?>
                                <span class="text-gray-500 italic">Tidak dapat diubah</span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="text-center py-20 border-2 border-dashed border-gray-300 rounded-3xl">
                <p class="text-gray-600 text-xl font-semibold mb-4">Anda belum memiliki laporan apapun.</p>
                <a href="../users/lapor.php" class="inline-block bg-[#BBE11A] text-[#042C8F] px-8 py-3 rounded-2xl font-bold hover:scale-105 transition duration-300">
                    Mau buat laporan pertama?
                </a>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>