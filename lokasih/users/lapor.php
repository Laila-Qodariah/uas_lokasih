<?php
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lapor Sampah</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen p-10">

<div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-2xl">
    <h1 class="text-4xl font-bold text-center text-[#042C8F] mb-8">Pelaporan Sampah Liar</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-5">
            <label class="font-semibold text-[#042C8F]">
                Nama Pelapor
            </label>

            <input
                type="text"
                name="nama"
                class="w-full border p-3 rounded-xl mt-2"
                required>

        </div>

        <div class="mb-5">

            <label class="font-semibold text-[#042C8F]">
                Lokasi Sampah
            </label>

            <input
                type="text"
                name="lokasi"
                class="w-full border p-3 rounded-xl mt-2"
                required
            >

        </div>

        <div class="grid grid-cols-2 gap-5">

            <div>

                <label class="font-semibold text-[#042C8F]">
                    Latitude
                </label>

                <input
                    type="text"
                    id="latitude"
                    name="latitude"
                    class="w-full border p-3 rounded-xl mt-2"
                >

            </div>

            <div>

                <label class="font-semibold text-[#042C8F]">
                    Longitude
                </label>

                <input
                    type="text"
                    id="longitude"
                    name="longitude"
                    class="w-full border p-3 rounded-xl mt-2"
                >

            </div>
                <div class="mb-4">
                    <button type="button" 
                            onclick="getLocation()" 
                            class="bg-[#042C8F] text-white px-4 py-2 rounded-xl text-sm hover:bg-[#4891E7] transition">
                        📍 Gunakan Lokasi Terkini 
                    </button>
                </div>

        </div>

        <div class="mb-5 mt-5">

            <label class="font-semibold text-[#042C8F]">
                Foto Sampah
            </label>

            <input
                type="file"
                name="foto"
                class="w-full border p-3 rounded-xl mt-2"
                required
            >

        </div>

        <div class="mb-5">

            <label class="font-semibold text-[#042C8F]">
                Deskripsi
            </label>

            <textarea
                name="deskripsi"
                class="w-full border p-3 rounded-xl mt-2 h-32"
            ></textarea>

        </div>

        <button
            type="submit"
            name="kirim"
            class="w-full
            bg-[#4891E7]
            hover:bg-[#042C8F]
            duration-300
            text-white
            font-bold
            py-4
            rounded-xl"
        >
            Kirim Laporan
        </button>

    </form>

</div>

<script>
navigator.geolocation.getCurrentPosition(function(position) {

    document.getElementById('latitude').value =
    position.coords.latitude;

    document.getElementById('longitude').value =
    position.coords.longitude;

});

</script>
<script>
function getLocation() {
    if (navigator.geolocation) {
        // Menampilkan pesan loading
        alert("Mengambil lokasi... mohon tunggu sebentar.");
        
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        alert("Geolocation tidak didukung oleh browser Anda.");
    }
}

function showPosition(position) {
    // Mengisi input Latitude & Longitude secara otomatis
    document.querySelector('input[name="latitude"]').value = position.coords.latitude;
    document.querySelector('input[name="longitude"]').value = position.coords.longitude;
    
    alert("Lokasi berhasil didapatkan!");
}

function showError(error) {
    switch(error.code) {
        case error.PERMISSION_DENIED:
            alert("User menolak permintaan geolokasi.");
            break;
        case error.POSITION_UNAVAILABLE:
            alert("Informasi lokasi tidak tersedia.");
            break;
        case error.TIMEOUT:
            alert("Waktu permintaan lokasi habis.");
            break;
    }
}
</script>
</body>
</html>

<?php

if(isset($_POST['kirim'])){

    $nama       = $_POST['nama'];
    $lokasi     = $_POST['lokasi'];
    $latitude   = $_POST['latitude'];
    $longitude  = $_POST['longitude'];
    $deskripsi  = $_POST['deskripsi'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        '../assets/uploads/' . $foto
    );

    mysqli_query(
        $conn,
        "INSERT INTO laporan
        VALUES(
            NULL,
            '$nama',
            '$lokasi',
            '$latitude',
            '$longitude',
            '$foto',
            '$deskripsi',
            'Menunggu',
            NOW()
        )"
    );

    echo "
    <script>
        alert('Laporan berhasil dikirim');
        window.location='laporan_saya.php';
    </script>
    ";
}
?>
