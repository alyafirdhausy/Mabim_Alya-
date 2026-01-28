<?php
session_start();
if(!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
echo "<h1>Terimakasih telah mengunjungi saya</h1>";
echo $_SESSION['username'];
?>