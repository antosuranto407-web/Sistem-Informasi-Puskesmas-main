<?php
$koneksi = mysqli_connect("localhost", "root", "", "sistem-informasi-puskesmas-master");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>