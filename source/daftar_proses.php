<?php
session_start();
include '../config/koneksi.php';

$user_id = $_SESSION['id'];
$poli = $_POST['poli'];
$dokter = $_POST['dokter'];
$tanggal = $_POST['tanggal'];
$keluhan = $_POST['keluhan'];

mysqli_query($koneksi, "INSERT INTO pendaftaran 
(user_id, poli, dokter, tanggal, keluhan) 
VALUES ('$user_id','$poli','$dokter','$tanggal','$keluhan')");

header("Location: ../resources/frontend/dashboard_pasien.php");
?>