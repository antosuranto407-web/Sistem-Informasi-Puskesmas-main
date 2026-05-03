<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

include '../../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pasien</title>
</head>
<body>

<h2>Selamat datang, <?php echo $_SESSION['nama']; ?>!</h2>

<p>ID User: <?php echo $_SESSION['id']; ?></p>

<p>Ini halaman pasien.</p>

<a href="daftar_berobat.php">Daftar Berobat</a>
<br><br>

<a href="logout.php">Logout</a>

<hr>

<h3>Data Pendaftaran:</h3>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM pendaftaran");

while ($row = mysqli_fetch_assoc($data)) {
    echo "Poli: " . $row['poli'] . "<br>";
    echo "Dokter: " . $row['dokter'] . "<br>";
    echo "Tanggal: " . $row['tanggal'] . "<br>";
    echo "Keluhan: " . $row['keluhan'] . "<br>";
    echo "<hr>";
}
?>

</body>
</html>