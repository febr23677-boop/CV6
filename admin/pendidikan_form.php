<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$pendidikan = [
    'id' => '',
    'jenjang' => '',
    'instansi' => '',
    'jurusan' => '',
    'tahun_masuk' => '',
    'tahun_lulus' => '',
    'lokasi' => ''
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM pendidikan WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pendidikan = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Pendidikan</h1>

<form action="pendidikan_aksi.php" method="POST">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $pendidikan['id']; ?>">
    <?php endif; ?>
    
    <label for="jenjang">Jenjang</label>
    <input type="text" id="jenjang" name="jenjang" value="<?php echo htmlspecialchars($pendidikan['jenjang']); ?>" required>
    
    <label for="instansi">Institusi</label>
    <input type="text" id="instansi" name="instansi" value="<?php echo htmlspecialchars($pendidikan['instansi']); ?>" required>

    <label for="jurusan">Jurusan</label>
    <input type="text" id="jurusan" name="jurusan" value="<?php echo htmlspecialchars($pendidikan['jurusan']); ?>" required>

    <label for="tahun_masuk">Tahun Masuk</label>
    <input type="number" id="tahun_masuk" name="tahun_masuk" value="<?php echo htmlspecialchars($pendidikan['tahun_masuk']); ?>" required>

    <label for="tahun_lulus">Tahun Lulus</label>
    <input type="number" id="tahun_lulus" name="tahun_lulus" value="<?php echo htmlspecialchars($pendidikan['tahun_lulus']); ?>" required>

    <label for="lokasi">Lokasi</label>
    <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($pendidikan['lokasi']); ?>" required>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>