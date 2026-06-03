<?php
session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../login.php');
}

$total = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM laporan"
    )
);

$diproses = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM laporan
        WHERE status_pekerjaan='Diproses'"
    )
);

$selesai = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM laporan
        WHERE status_pekerjaan='Selesai'"
    )
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen">

<div class="bg-[#042C8F] p-5 flex justify-between items-center">
    <a href="dashboard.php" class="text-3xl font-bold text-white">
        ♻ Lokasih
    </a>

    <div class="flex gap-3 items-center">
        <a href="index_login.php" 
           class="bg-[#4891E7] text-white px-5 py-2 rounded-full font-medium">
            Dashboard
        </a>
        
        <a href="laporan.php" 
           class="bg-[#4891E7] text-white px-5 py-2 rounded-full font-medium">
            Data Laporan
        </a>
        
        <a href="logout.php" 
           class="bg-red-500 text-white px-5 py-2 rounded-xl font-bold ml-2">
            Logout
        </a>
    </div>
</div>

<div class="px-10 pt-10 pb-2">
    <h1 class="text-4xl font-bold text-[#042C8F] capitalize">
        Halo, <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'admin'; ?>
    </h1>
</div>
<div class="grid grid-cols-3 gap-6 px-10 pb-10 pt-4">
    <div class="bg-[#E8F957] p-8 rounded-3xl shadow-xl">
        <h2 class="text-2xl font-bold text-[#042C8F]">
            Total Laporan
        </h2>
        <p class="text-5xl font-bold text-[#042C8F] mt-5">
            <?php echo $total; ?>
        </p>
    </div>

    <div class="bg-[#86D0FD] p-8 rounded-3xl shadow-xl">
        <h2 class="text-2xl font-bold text-[#042C8F]">
            Diproses
        </h2>
        <p class="text-5xl font-bold text-[#042C8F] mt-5">
            <?php echo $diproses; ?>
        </p>
    </div>

    <div class="bg-[#BBE11A] p-8 rounded-3xl shadow-xl">
        <h2 class="text-2xl font-bold text-[#042C8F]">
            Selesai
        </h2>
        <p class="text-5xl font-bold text-[#042C8F] mt-5">
            <?php echo $selesai; ?>
        </p>
    </div>
</div>

<div class="bg-white mx-10 p-8 rounded-3xl shadow-2xl mb-10">
    <h2 class="text-2xl font-bold text-[#042C8F] mb-5">
        Grafik Pelaporan
    </h2>
    <canvas id="grafik"></canvas>
</div>

<script>
const ctx = document.getElementById('grafik');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            'Total',
            'Diproses',
            'Selesai'
        ],
        datasets: [{
            label: 'Data Laporan',
            data: [
                <?php echo $total; ?>,
                <?php echo $diproses; ?>,
                <?php echo $selesai; ?>
            ]
        }]
    }
});
</script>
</body>
</html>