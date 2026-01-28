<?php
session_start();
// ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
$user_benar = "admin";
$pass_benar = "12345";
// Validasi
if (($username == $user_benar && $password == $pass_benar)) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    echo "<script>
    alert('Login Gagal: Username atau Password salah.');
    window.location.href = 'index.php';
    </script>";
}
?>