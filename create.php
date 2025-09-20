include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jekel = $_POST['jekel'];
    $tanggalLahir = $_POST['tanggalLahir'];
    $stmt = $conn->prepare("INSERT INTO students (nama, jekel, tanggalLahir) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $jekel, $tanggalLahir);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<h2>Tambah Siswa</h2>
<form method="post" action="">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>
    <label>Jenis Kelamin:</label><br>
    <select name="jekel" required>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select><br><br>
    <label>Tanggal Lahir:</label><br>
    <input type="date" name="tanggalLahir" required><br><br>
    <button type="submit">Simpan</button>
</form>
<a href="index.php">Kembali</a>
