<!DOCTYPE html>
<html>
<head>
    <title>Register Pasien</title>
</head>
<body>

<h2>Registrasi Pasien</h2>

<form method="POST" action="../../source/register_proses.php">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Daftar</button>
</form>

</body>
</html>