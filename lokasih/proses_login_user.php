<?php
session_start();

include 'config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);
$captcha  = $_POST['captcha'];

if($captcha != $_SESSION['captcha_user']){

    echo "
    <script>
        alert('Captcha salah!');
        window.location='login_user.php';
    </script>
    ";

    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'"
);

$data = mysqli_num_rows($query);

if($data > 0){

    $user = mysqli_fetch_assoc($query);

    $_SESSION['login_user'] = true;
    $_SESSION['id_user']    = $user['id'];
    $_SESSION['nama_user']  = $user['nama'];
    $_SESSION['username']   = $user['username'];

    echo "
    <script>
        alert('Login berhasil!');
        window.location='users/dashboard.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Username atau password salah!');
        window.location='login_user.php';
    </script>
    ";
}
?>
```
