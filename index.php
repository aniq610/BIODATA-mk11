
<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>
</head>
<body>

    <h2>BORANG BIODATA PELAJAR</h2>

    <form action="proses.php" method="POST">

        <label>Nama:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>No. Matrik:</label><br>
        <input type="text" name="matrik" required>
        <br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required>
        <br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" required>
        <br><br>

        <label>No. Telefon:</label><br>
        <input type="text" name="telefon" required>
        <br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required></textarea>
        <br><br>

        <input type="submit" value="Hantar">

    </form>

</body>
</html>
