<?php
session_start();

include 'config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);
$captcha  = $_POST['captcha'];

if ($captcha != $_SESSION['captcha']) {

    echo "
    <script>
        alert('Captcha salah');
        window.location='login.php';
    </script>
    ";

    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM staff
    WHERE username='$username'
    AND password='$password'"
);

$data = mysqli_num_rows($query);

if ($data > 0) {

    $_SESSION['login'] = true;

    header('Location: admin/dashboard.php');

} else {

    echo "
    <script>
        alert('Username atau password salah');
        window.location='login.php';
    </script>
    ";
}
?>