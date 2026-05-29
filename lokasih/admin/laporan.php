<?php
session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../login.php');
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM laporan
    ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Laporan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen p-10">
    <div class="bg-white p-8 rounded-3xl shadow-2xl">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-[#042C8F]">
                Data Laporan Sampah
            </h1>
            <a href="dashboard.php" class="bg-[#4891E7] text-white px-5 py-3 rounded-xl"> Kembali</a>
        </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <tr class="bg-[#042C8F] text-white">

                <th class="p-4">No</th>
                <th>Pelapor</th>
                <th>Lokasi</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Status</th>
                <th>Foto</th>
                <th>Aksi</th>

            </tr>
            <?php $no = 1; ?>
            <?php while($row = mysqli_fetch_assoc($data)){ ?>
            <tr class="border-b text-center">
                <td class="p-4">
                    <?php echo $no++; ?>
                </td>
                <td>
                    <?php echo $row['nama_pelapor']; ?>
                </td>
                <td>
                    <?php echo $row['lokasi']; ?>
                </td>
                <td>
                    <?php echo $row['latitude']; ?>
                </td>
                <td>
                    <?php echo $row['longitude']; ?>
                </td>

                <td>
                    <span class="px-4 py-2 rounded-xl
                    <?php
                    if($row['status_pekerjaan'] == 'Menunggu'){
                        echo 'bg-yellow-300';
                    } elseif($row['status_pekerjaan'] == 'Diproses'){
                        echo 'bg-blue-300';
                    } else {
                        echo 'bg-green-300';
                    }
                    ?>">
                        <?php echo $row['status_pekerjaan']; ?>
                    </span>
                </td>
                <td>
                    <img
                        src="../assets/uploads/<?php echo $row['foto']; ?>"
                        class="w-24 h-24 object-cover rounded-xl mx-auto">
                </td>
                <td>
                    <div class="flex gap-2 justify-center">
                        <a
                            href="edit.php?id=<?php echo $row['id']; ?>"
                            class="bg-yellow-400
                            text-white
                            px-4
                            py-2
                            rounded-lg">Edit</a>
                        <a
                            href="hapus.php?id=<?php echo $row['id']; ?>"
                            onclick="return confirm('Yakin ingin hapus data?')"
                            class="bg-red-500
                            text-white
                            px-4
                            py-2
                            rounded-lg">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>