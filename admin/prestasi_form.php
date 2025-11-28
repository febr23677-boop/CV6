<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$prestasi = [
    'id' => '',
    'judul' => '',
    'penyelenggara' => '',
    'tahun' => '',
    'deskripsi' => ''
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM prestasi WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $prestasi = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Prestasi</h1>

<form action="prestasi_aksi.php" method="POST">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $prestasi['id']; ?>">
    <?php endif; ?>
    
    <label for="judul">Judul Prestasi</label>
    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($prestasi['judul']); ?>" required>
    
    <label for="penyelenggara">Penyelenggara</label>
    <input type="text" id="penyelenggara" name="penyelenggara" value="<?php echo htmlspecialchars($prestasi['penyelenggara']); ?>" required>

    <label for="tahun">Tahun</label>
    <input type="number" id="tahun" name="tahun" value="<?php echo htmlspecialchars($prestasi['tahun']); ?>" required>

    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($prestasi['deskripsi']); ?></textarea>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>