<?php
include 'config/koneksi.php';

if(isset($_POST['register'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'"
    );

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Username sudah digunakan!');
            window.location='register_user.php';
        </script>
        ";

        exit;
    }

    mysqli_query(
        $conn,
        "INSERT INTO users
        VALUES(
            NULL,
            '$nama',
            '$email',
            '$username',
            '$password'
        )"
    );

    echo "
    <script>
        alert('Registrasi berhasil!');
        window.location='login_user.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lokasih ── Register User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#C1E5FB] min-h-screen flex flex-col">

<!--NAVBAR-->
    <nav class="bg-[#042C8F] w-full py-4 shadow-md sticky top-0 z-50 px-10 py-4 flex justify-between items-center bg-smalt shadow-lg"></div>
        <h1 class="text-3xl font-black text-white">♻ Lokasih</h1>    
            <div class="flex gap-4">
                <a href="login.php" class="bg-white hover:bg-[#BBE11A] duration-300 text-smalt px-6 py-2 rounded-xl font-bold shadow-xl">Login Admin</a>
            </div>
    </nav>

    <div class="flex-grow flex items-center justify-center mt-10 mb-10 p-6">
        
        <div class="w-[400px] bg-white p-8 rounded-3xl shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-[#042C8F]">Register</h1>
                <p class="text-gray-600 mt-2">Siap Menjadi Pahlawan Baru? <br> Segera Buat akun baru anda!</p>
            </div>

            <form method="POST">
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Nama Lengkap</label>
                    <input type="text" name="nama" class="w-full border p-3 rounded-xl mt-2" required>
                </div>
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Email</label>
                    <input type="email" name="email" class="w-full border p-3 rounded-xl mt-2" required>
                </div>
                <div class="mb-5">
                    <label class="font-semibold text-[#042C8F]">Username</label>
                    <input type="text" name="username" class="w-full border p-3 rounded-xl mt-2" required>
                </div>
                
                <div class="mb-5 relative">
                    <label class="font-semibold text-[#042C8F]">Password</label>
                    
                    <input type="password" name="password" id="passwordField" 
                        class="w-full border p-3 rounded-xl mt-2 pr-12" required>
                    
                    <button type="button" onclick="togglePassword()" 
                            class="absolute right-3 top-[46px] w-8 h-8 flex items-center justify-center text-gray-500 hover:text-[#042C8F] cursor-pointer">
                        <div id="eyeIcon">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </div>
                    </button>
                </div>

                <button type="submit" name="register" class="w-full bg-[#4891E7] hover:bg-[#042C8F] duration-300 text-white font-bold py-3 rounded-xl">
                    REGISTER
                </button>
            </form>

            <div class="text-center mt-6">
                <p class="text-sm text-gray-600">Sudah punya akun? 
                    <a href="login_user.php" class="text-[#042C8F] font-bold hover:underline">Login Sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <footer class="bg-[#042C8F] text-white py-6 text-center">
        <h2 class="text-xl font-black">Lokasih</h2>
        <p class="text-sm opacity-80 mt-1">Sistem Pelaporan Sampah Liar Berbasis Web</p>
    </footer>

    <script>
    function togglePassword() {
        const field = document.getElementById("passwordField");
        const iconContainer = document.getElementById("eyeIcon");
        
        if (field.type === "password") {
            field.type = "text";
            iconContainer.innerHTML = `
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>`;
        } else {
            field.type = "password";
            iconContainer.innerHTML = `
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>`;
        }
    }
    </script>
</body>
</html>