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

    <!--NAVBAR-->
    <nav class="bg-[#042C8F] w-full py-4 shadow-md sticky top-0 z-50 px-10 py-4 flex justify-between items-center bg-smalt shadow-lg"></div>
        <h1 class="text-3xl font-black text-white">♻ Lokasih</h1>
            <div class="flex gap-3">
                <a href="index.php" class="bg-white hover:bg-[#BBE11A] duration-300 text-smalt px-6 py-2 rounded-xl font-bold shadow-xl">Kembali</a>
                <a href="login.php" class="bg-white hover:bg-blue-600 duration-300 text-smalt px-6 py-2 rounded-xl font-bold shadow-xl">Login Admin</a>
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