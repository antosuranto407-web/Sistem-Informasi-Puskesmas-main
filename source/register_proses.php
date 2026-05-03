<?php
include '../config/koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = md5($_POST['password']);

$query = "INSERT INTO users (nama, email, password) 
          VALUES ('$nama', '$email', '$password')";

mysqli_query($koneksi, $query);

header("Location: ../resources/frontend/login.php");
exit;
?>