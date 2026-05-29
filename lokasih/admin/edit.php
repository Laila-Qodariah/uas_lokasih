<?php
session_start();

include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../login.php');
}

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM laporan
    WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE laporan
        SET status_pekerjaan='$status'
        WHERE id='$id'"
    );

    echo "
    <script>
        alert('Status berhasil diupdate');
        window.location='laporan.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Status</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen flex items-center justify-center">

<div class="bg-white p-10 rounded-3xl shadow-2xl w-[500px]">

    <h1 class="text-3xl font-bold text-center text-[#042C8F] mb-8">
        Update Status Laporan
    </h1>

    <form method="POST">

        <div class="mb-5">

            <label class="font-semibold text-[#042C8F]">
                Nama Pelapor
            </label>

            <input
                type="text"
                value="<?php echo $row['nama_pelapor']; ?>"
                class="w-full border p-3 rounded-xl mt-2 bg-gray-100"
                readonly
            >

        </div>

        <div class="mb-5">

            <label class="font-semibold text-[#042C8F]">
                Lokasi
            </label>

            <input
                type="text"
                value="<?php echo $row['lokasi']; ?>"
                class="w-full border p-3 rounded-xl mt-2 bg-gray-100"
                readonly
            >

        </div>

        <div class="mb-5">

            <label class="font-semibold text-[#042C8F]">
                Status Pekerjaan
            </label>

            <select
                name="status"
                class="w-full border p-3 rounded-xl mt-2"
            >

                <option value="Menunggu"
                <?php
                if($row['status_pekerjaan'] == 'Menunggu'){
                    echo 'selected';
                }
                ?>>
                    Menunggu
                </option>

                <option value="Diproses"
                <?php
                if($row['status_pekerjaan'] == 'Diproses'){
                    echo 'selected';
                }
                ?>>
                    Diproses
                </option>

                <option value="Selesai"
                <?php
                if($row['status_pekerjaan'] == 'Selesai'){
                    echo 'selected';
                }
                ?>>
                    Selesai
                </option>

            </select>

        </div>

        <button
            type="submit"
            name="update"
            class="w-full
            bg-[#4891E7]
            hover:bg-[#042C8F]
            duration-300
            text-white
            font-bold
            py-4
            rounded-xl"
        >
            Update Status
        </button>

    </form>

</div>

</body>
</html>
```
