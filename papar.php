
<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

    <h2>BIODATA PELAJAR</h2>

    <p>Nama:
    <?php echo htmlspecialchars($_SESSION['nama']); ?></p>

    <p>No. Matrik:
    <?php echo htmlspecialchars($_SESSION['matrik']); ?></p>

    <p>Kelas:
    <?php echo htmlspecialchars($_SESSION['kelas']); ?></p>

    <p>Umur:
    <?php echo htmlspecialchars($_SESSION['umur']); ?></p>

    <p>No. Telefon:
    <?php echo htmlspecialchars($_SESSION['telefon']); ?></p>

    <p>Alamat:
    <?php echo htmlspecialchars($_SESSION['alamat']); ?></p>

    <br>

    <a href="index.php">Kembali ke Borang</a>

    <br><br>

    <a href="logout.php">Padam Session</a>

</body>
</html>
