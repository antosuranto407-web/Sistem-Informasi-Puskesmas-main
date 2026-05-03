<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Berobat</title>
</head>
<body>

<h2>Form Daftar Berobat</h2>

<form method="POST" action="../../source/daftar_proses.php">

<label>Poli:</label><br>
<select name="poli">
    <option>Poli Umum</option>
    <option>Poli Gigi</option>
</select><br><br>

<label>Dokter:</label><br>
<select name="dokter">
    <option>Dr. Budi</option>
    <option>Dr. Siti</option>
</select><br><br>

<label>Tanggal:</label><br>
<input type="date" name="tanggal"><br><br>

<label>Keluhan:</label><br>
<textarea name="keluhan"></textarea><br><br>

<button type="submit">Daftar</button>

</form>

</body>
</html>