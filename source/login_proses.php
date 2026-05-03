<?php
if (!isset($_POST['email']) || !isset($_POST['password'])) {
    die("Akses tidak valid");
}
session_start();
$_SESSION['user_id'] = $data['id'];
$_SESSION['nama'] = $data['nama'];
include '../config/koneksi.php';


$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['id'] = $data['id'];
$_SESSION['nama'] = $data['nama'];
    header("Location: ../resources/frontend/daftar_berobat.php");
exit;
} else {
    echo "Login gagal!";
}
?>