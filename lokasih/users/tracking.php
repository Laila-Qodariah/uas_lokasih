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
    WHERE nama_pelapor='$_SESSION[nama_user]'
    ORDER BY id DESC"
);

$cek_laporan = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tracking Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen flex flex-col m-0 p-0">

<nav class="bg-[#042C8F] w-full shadow-lg sticky top-0 z-50 px-10 py-5 flex justify-between items-center">
    <h1 class="text-3xl font-black text-white">♻ Lokasih</h1>
    <div class="flex gap-3">
        <a href="dashboard.php" class="bg-white hover:bg-[#BBE11A] duration-300 text-[#042C8F] px-6 py-2 rounded-xl font-bold shadow-xl">Kembali</a>
    </div>
</nav>

<div class="p-10 flex-1">
    <div class="bg-white/80 backdrop-blur-lg p-8 rounded-3xl shadow-2xl">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-bold text-[#042C8F]">Tracking Laporan</h1>
                <p class="text-gray-600 mt-2">Pantau progres penanganan laporan sampah Anda</p>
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

        <div class="grid gap-6">
            <?php if($cek_laporan > 0) { ?>
                <?php while($row = mysqli_fetch_assoc($data)){ ?>
                <div class="bg-white p-6 rounded-3xl shadow-lg border-l-[10px] <?php 
                    if($row['status_pekerjaan'] == 'Menunggu'){ echo 'border-yellow-400'; } 
                    elseif($row['status_pekerjaan'] == 'Diproses'){ echo 'border-blue-400'; } 
                    else { echo 'border-green-400'; } ?>">
                    
                    <div class="flex justify-between items-start">
                        <div class="flex gap-5">
                            <img src="../assets/uploads/<?php echo $row['foto']; ?>" class="w-32 h-32 rounded-2xl object-cover shadow-lg">
                            <div>
                                <h2 class="text-2xl font-bold text-[#042C8F]"><?php echo $row['lokasi']; ?></h2>
                                <p class="text-gray-600 mt-2"><?php echo $row['deskripsi']; ?></p>
                                <div class="mt-4 text-sm">
                                    <p class="font-semibold text-[#042C8F]">Lat: <span class="font-normal"><?php echo $row['latitude']; ?></span></p>
                                    <p class="font-semibold text-[#042C8F]">Long: <span class="font-normal"><?php echo $row['longitude']; ?></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-5 py-2 rounded-2xl font-bold <?php 
                                if($row['status_pekerjaan'] == 'Menunggu'){ echo 'bg-yellow-300 text-[#042C8F]'; } 
                                elseif($row['status_pekerjaan'] == 'Diproses'){ echo 'bg-blue-300 text-[#042C8F]'; } 
                                else { echo 'bg-green-300 text-[#042C8F]'; } ?>">
                                <?php echo $row['status_pekerjaan']; ?>
                            </span>
                            <p class="text-gray-500 mt-5"><?php echo $row['tanggal']; ?></p>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-between">
                        <?php $steps = ['Menunggu', 'Diproses', 'Selesai']; 
                              $colors = ['yellow-400', 'blue-400', 'green-400'];
                              foreach($steps as $index => $step) {
                                  $isActive = ($row['status_pekerjaan'] == $step || ($step == 'Diproses' && $row['status_pekerjaan'] == 'Selesai'));
                                  $color = $colors[$index];
                        ?>
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold <?php echo $isActive ? 'bg-'.$color : 'bg-gray-300'; ?>">
                                    <?php echo $index + 1; ?>
                                </div>
                                <p class="mt-2 font-semibold text-[#042C8F]"><?php echo $step; ?></p>
                            </div>
                            <?php if($index < 2) echo '<div class="flex-1 h-2 bg-gray-200 mx-2 rounded-full"></div>'; ?>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            <?php } else { ?>
                <div class="text-center py-20 border-2 border-dashed border-gray-300 rounded-3xl">
                    <p class="text-gray-600 text-xl font-semibold mb-4">Anda belum memiliki laporan untuk dilacak.</p>
                    <a href="../users/lapor.php" class="inline-block bg-[#BBE11A] text-[#042C8F] px-8 py-3 rounded-2xl font-bold hover:scale-105 transition duration-300">Buat Laporan</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>