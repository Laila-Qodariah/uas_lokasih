<?php
session_start();

$captcha = substr(
    str_shuffle(
        "abcdefghijkmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"
    ),
    0,
    4
);

$_SESSION['captcha_user'] = $captcha;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login User - Lokasih</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen flex flex-col">

    <nav class="bg-[#042C8F] w-full py-4 shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-2">
                <span class="text-2xl font-black text-white">♻ Lokasih</span>
            </a>

            <div class="flex gap-3">
                <a href="index.php" 
                   class="bg-white text-[#042C8F] font-bold px-6 py-2 rounded-lg hover:bg-gray-100 transition">
                   Kembali
                </a>
                <a href="login.php" 
                   class="bg-white/20 text-white font-bold px-6 py-2 rounded-lg hover:bg-white/30 transition border border-white/20">
                   Login Admin
                </a>
            </div>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center mt-10 mb-10">
        
        <div class="w-[400px] bg-white p-8 rounded-3xl shadow-2xl">
            <h1 class="text-4xl font-bold center text-center text-[#042C8F] mb-8">Login User</h1>
            
            <form action="proses_login_user.php" method="POST">
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Username</label>
                    <input type="text" name="username" class="w-full border p-3 rounded-xl mt-2" required>
                </div>
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Password</label>
                    <input type="password" name="password" class="w-full border p-3 rounded-xl mt-2" required>
                </div>
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Captcha</label>
                    <div class="bg-[#BBE11A] text-[#042C8F] text-3xl font-bold tracking-[10px] text-center py-4 rounded-xl mt-2 mb-3">
                        <?php echo $captcha; ?>
                    </div>
                    <input type="text" name="captcha" class="w-full border p-3 rounded-xl" placeholder="Masukkan captcha" required>
                </div>
                <button type="submit" name="login" class="w-full bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white font-bold py-3 rounded-xl">
                    LOGIN
                </button>
            </form>

            <div class="text-center mt-6">
                <p class="text-sm text-gray-600">Belum punya akun? 
                    <a href="register_user.php" class="text-[#042C8F] font-bold hover:underline">Register Sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <footer class="bg-[#042C8F] text-white py-6 text-center">
        <h2 class="text-xl font-black">Lokasih</h2>
        <p class="text-sm opacity-80 mt-1">Sistem Pelaporan Sampah Liar Berbasis Web</p>
    </footer>

</body>
</html>