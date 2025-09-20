}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jekel = $_POST['jekel'];
    $tanggalLahir = $_POST['tanggalLahir'];
    $stmt = $conn->prepare("UPDATE students SET nama=?, jekel=?, tanggalLahir=? WHERE id=?");
    $stmt->bind_param("sssi", $nama, $jekel, $tanggalLahir, $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<h2>Edit Siswa</h2>
<form method="post" action="">
    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($student['nama']) ?>" required><br><br>
    <label>Jenis Kelamin:</label><br>
    <select name="jekel" required>
        <option value="L" <?= $student['jekel'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= $student['jekel'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
    </select><br><br>
    <label>Tanggal Lahir:</label><br>
    <input type="date" name="tanggalLahir" value="<?= $student['tanggalLahir'] ?>" required><br><br>
    <button type="submit">Update</button>
</form>
<a href="index.php">Kembali</a>
