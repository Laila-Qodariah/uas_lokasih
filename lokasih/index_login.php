<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lokasih ── Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pear: '#BBE11A',
                        celestial: '#86D0FD',
                        havelock: '#4891E7',
                        smalt: '#042C8F',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-celestial overflow-x-hidden text-[#042C8F]">
    <!-- EFEK BLUR DINAMIS -->
<div class="fixed top-[-5%] left-[-5%] w-[30%] h-[30%] bg-pear rounded-full blur-[150px] opacity-40 -z-10"></div>
<div class="fixed top-[30%] right-[-10%] w-[35%] h-[35%] bg-white rounded-full blur-[150px] opacity-30 -z-10"></div>
<div class="fixed bottom-[10%] left-[15%] w-[25%] h-[25%] bg-havelock rounded-full blur-[150px] opacity-30 -z-10"></div>
<div class="fixed bottom-[-5%] right-[5%] w-[30%] h-[30%] bg-pear rounded-full blur-[150px] opacity-30 -z-10"></div>

<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-[#BBE11A] rounded-full mix-blend-multiply filter blur-[120px] opacity-40 animate-pulse"></div>
    <div class="absolute top-[20%] right-[5%] w-[45%] h-[45%] bg-[#86D0FD] rounded-full mix-blend-multiply filter blur-[120px] opacity-50"></div>
    <div class="absolute -bottom-[10%] left-[20%] w-[40%] h-[40%] bg-[#4891E7] rounded-full mix-blend-multiply filter blur-[120px] opacity-40"></div>
</div>

<!-- NAVBAR -->
<div class="sticky top-0 z-50 px-10 py-4 flex justify-between items-center bg-[#042C8F] shadow-lg">
    <a href="index.php" class="text-3xl font-black text-white hover:opacity-80">♻ Lokasih</a>
    
    <!-- Ikon Akun (Sudah berwarna putih) -->
    <div class="relative">
        <button onclick="toggleDropdown()" class="text-white text-4xl hover:text-gray-300 transition duration-300 focus:outline-none">
            👤
        </button>
        
        <!-- Dropdown Menu -->
        <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl py-2 z-50">
            <a href="../laporan_saya.php" class="block px-4 py-2 text-[#042C8F] hover:bg-gray-100 font-bold">Laporan Saya</a>
            <a href="../tracking.php" class="block px-4 py-2 text-[#042C8F] hover:bg-gray-100 font-bold">Tracking</a>
            <div class="border-t my-1 border-gray-100"></div>
            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 font-bold">Logout</a>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
        document.getElementById("dropdownMenu").classList.toggle("hidden");
    }

    // Menutup dropdown jika klik di luar area
    window.onclick = function(event) {
        if (!event.target.matches('button')) {
            var dropdown = document.getElementById("dropdownMenu");
            if (!dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
            }
        }
    }
</script>

<!--Carousel-->
<section class="relative z-10 px-20 py-20">
    <div class="grid lg:grid-cols-5 gap-12 items-center">
        <div class="lg:col-span-2">
            <h1 class="text-5xl font-black leading-tight text-[#042C8F]"><span class="text-red-600">Sampah Liar Merajalela!</span><br>Mau Sampai Kapan Kita Cuma Diam?</h1>
            <p class="text-lg text-gray-700 mt-6 leading-relaxed">
                Saatnya ambil tindakan! <b>Lokasih</b> hadir untuk memudahkan kamu melaporkan lokasi sampah liar di sekitarmu dengan cepat dan akurat. Yuk, pantau proses pembersihannya secara <i>real-time</i> dan mulai aksi bersih-bersih dari sekarang. Langkah kecil kamu hari ini adalah dampak besar buat lingkungan kita nanti!
            </p>
            <div class="flex gap-5 mt-8">
            </div>
        </div>

        <div class="lg:col-span-3 w-full">
            <div class="swiper mySwiper rounded-[40px] shadow-2xl overflow-hidden border-4 border-white/50 w-full">
                <div class="swiper-wrapper">
                    <?php 
                    $cirebon_photos = [
                        'https://dlh.cirebonkota.go.id/storage/14/posts/20251018/c412f1ad-8197-4ece-8e3d-ab537d2c5024.png',
                        'assets/sampah1.png',
                        'assets/sampah2.png',
                        'assets/sampah3.png',
                        'assets/sampah4.png',
                        'assets/sampah5.png',

                    ];
                    foreach($cirebon_photos as $photo) { ?>
                        <div class="swiper-slide">
                            <img src="<?php echo $photo; ?>" class="w-full h-[500px] object-cover" alt="Kondisi Sampah di Indonesia">
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>

<script>
  var swiper = new Swiper(".mySwiper", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    pagination: { el: ".swiper-pagination", clickable: true },
  });
</script>

<!-- teks ajakan-->
<section class="relative z-10 px-20 py-20">
    <div class="grid grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-[#042C8F] font-bold text-lg mb-2 flex items-center gap-2">
                <span class="animate-pulse">✨</span> Yuk, jadi pahlawan lingkungan lokal!
            </p>
            <h1 class="text-5xl font-black leading-tight">Sistem Pelaporan<br>Sampah Liar Modern</h1>
            
            <p class="text-lg text-gray-700 mt-6 leading-relaxed">
                LOKASIH adalah platform digital solutif yang dirancang untuk menciptakan lingkungan yang lebih bersih, sehat, dan nyaman. 
                Kami percaya bahwa lingkungan yang bersih adalah hak semua warga, maka dari itu kami membuat sistem ini sesimpel mungkin agar kamu bisa berpartisipasi tanpa ribet.
            </p>

            <div class="flex gap-5 mt-8">
                <a href="register_user.php" class="bg-[#BBE11A] hover:scale-105 duration-300 text-[#042C8F] font-black px-8 py-3 rounded-2xl shadow-xl">Mulai Melapor</a>
                <a href="login_user.php" class="bg-[#4891E7] hover:scale-105 duration-300 text-white font-black px-8 py-3 rounded-2xl shadow-xl">Tracking Laporan</a>
            </div>
        </div>
        
        <div class="flex justify-center">
            <div class="bg-white/70 backdrop-blur-xl rounded-[40px] p-10 shadow-2xl w-full max-w-md">
                <img src="https://cdn-icons-png.flaticon.com/512/3082/3082037.png" class="w-full">
            </div>
        </div>
    </div>
</section>

<!--Tutor-->
<section class="px-10 py-20">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-black text-[#042C8F] text-center mb-12">
            Apa yang Bisa Kamu Lakukan Sebagai Pahlawan?
        </h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white/20 backdrop-blur-lg border border-white/40 p-12 rounded-3xl shadow-xl hover:scale-105 duration-300">
                <div class="text-6xl mb-4">📍</div>
                <h3 class="text-xl font-black text-[#042C8F] mb-2">Melaporkan Sampah</h3>
                <p class="text-[#042C8F]/80 text-sm">Kirimkan titik lokasi sampah liar di sekitarmu hanya dengan beberapa klik.</p>
            </div>

            <div class="bg-white/20 backdrop-blur-lg border border-white/40 p-12 rounded-3xl shadow-xl hover:scale-105 duration-300">
                <div class="text-6xl mb-4">📸</div>
                <h3 class="text-xl font-black text-[#042C8F] mb-2">Memberikan Bukti</h3>
                <p class="text-[#042C8F]/80 text-sm">Unggah foto kondisi sampah untuk membantu petugas memetakan lokasi dengan akurat.</p>
            </div>

            <div class="bg-white/20 backdrop-blur-lg border border-white/40 p-12 rounded-3xl shadow-xl hover:scale-105 duration-300">
                <div class="text-6xl mb-4">🔄</div>
                <h3 class="text-xl font-black text-[#042C8F] mb-2">Pantau Status</h3>
                <p class="text-[#042C8F]/80 text-sm">Lihat perkembangan laporanmu secara real-time—apakah sedang diverifikasi, diproses, atau selesai.</p>
            </div>

            <div class="bg-white/20 backdrop-blur-lg border border-white/40 p-12 rounded-3xl shadow-xl hover:scale-105 duration-300">
                <div class="text-6xl mb-4">🌟</div>
                <h3 class="text-xl font-black text-[#042C8F] mb-2">Kontribusi Positif</h3>
                <p class="text-[#042C8F]/80 text-sm">Berpartisipasi aktif dalam menjaga estetika dan kesehatan lingkungan kota kita.</p>
            </div>
        </div>
    </div>
</section>

<!--Proses Pelaporan-->
<section class="relative z-10 px-10 py-20">
    <h2 class="text-5xl font-black text-center mb-10">Proses Pelaporan</h2>
    
    <div class="max-w-4xl mx-auto relative">
        <div class="absolute left-1/2 top-0 bottom-0 w-1 bg-[#4891E7]/30 -ml-0.5"></div>

        <?php 
        $steps = [
            ['1', 'Lapor', 'Temukan titik sampah liar, Unggah foto sampah dan tandai lokasinya di peta.', 'bg-[#BBE11A]', 'text-left'],
            ['2', 'Verifikasi', 'Tim kami akan mengecek dan memvalidasi laporan Anda agar segera diproses.', 'bg-[#86D0FD]', 'text-right'],
            ['3', 'Diproses', 'Petugas lapangan diterjunkan langsung ke lokasi untuk pembersihan.', 'bg-[#4891E7]', 'text-left'],
            ['4', 'Selesai', 'Status laporan akan diperbarui saat pembersihan telah selesai.', 'bg-[#042C8F]', 'text-right']
        ];

        foreach($steps as $i => $s) {
            $isLeft = ($i % 2 == 0);
        ?>
        <div class="flex items-center justify-between mb-8 w-full <?php echo $isLeft ? '' : 'flex-row-reverse'; ?>">
            <div class="w-5/12"></div>
            <div class="z-10 w-16 h-16 <?php echo $s[3]; ?> rounded-full flex items-center justify-center text-2xl font-black text-white shadow-lg border-4 border-white shrink-0">
                <?php echo $s[0]; ?>
            </div>
            <div class="w-5/12 bg-white/70 backdrop-blur p-6 rounded-3xl shadow-xl <?php echo $s[4]; ?>">
                <h3 class="text-xl font-black"><?php echo $s[1]; ?></h3>
                <p class="text-gray-700 mt-2"><?php echo $s[2]; ?></p>
            </div>
        </div>
        <?php } ?>
    </div>
</section>

<!-- Tombol Aksi-->
<div class="flex justify-center gap-6 mt-1">
    <a href="register_user.php" class="bg-[#BBE11A] hover:scale-105 duration-300 text-[#042C8F] text-lg font-black px-10 py-4 rounded-2xl shadow-xl">
        Mulai Melapor
    </a>
    <a href="login_user.php" class="bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white text-lg font-black px-10 py-4 rounded-2xl shadow-xl">
        Tracking Laporan
    </a>
</div>

<!-- Footer -->
<footer class="relative z-10 bg-[#042C8F] text-white py-12 mt-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-center md:text-left">
        
        <!-- Kolom 1: Branding -->
        <div>
            <h2 class="text-3xl font-black mb-3">Lokasih</h2>
            <p class="text-sm opacity-80 leading-relaxed">
                Sistem pelaporan sampah liar berbasis web untuk lingkungan yang lebih bersih, sehat, dan nyaman bagi warga Cirebon.
            </p>
        </div>

        <!-- Kolom 2: Navigasi Cepat -->
        <div>
            <h3 class="text-lg font-bold mb-4">Navigasi</h3>
            <ul class="text-sm space-y-2 opacity-80">
                <li><a href="index.php" class="hover:text-[#BBE11A]">Beranda</a></li>
                <li><a href="login_user.php" class="hover:text-[#BBE11A]">Tracking Laporan</a></li>
                <li><a href="register_user.php" class="hover:text-[#BBE11A]">Mulai Melapor</a></li>
                <li><a href="#" class="hover:text-[#BBE11A]">Tentang Kami</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Kontak -->
        <div>
            <h3 class="text-lg font-bold mb-4">Kontak Kami</h3>
            <ul class="text-sm space-y-2 opacity-80">
                <li>Email: info@lokasih.id</li>
                <li>Alamat: Cirebon, Jawa Barat</li>
            </ul>
        </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-white/10 mt-12 pt-8 text-center text-xs opacity-60">
        &copy; 2026 Lokasih. Seluruh hak cipta dilindungi.
    </div>
</footer>

</body>
</html>