<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$pengalaman = [
    'id' => '',
    'posisi' => '',
    'instansi' => '',
    'tahun' => '',
    'deskripsi' => ''
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM pengalaman WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pengalaman = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Pengalaman</h1>

<form action="pengalaman_aksi.php" method="POST">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $pengalaman['id']; ?>">
    <?php endif; ?>
    
    <label for="posisi">Posisi</label>
    <input type="text" id="posisi" name="posisi" value="<?php echo htmlspecialchars($pengalaman['posisi']); ?>" required>
    
    <label for="instansi">Instansi</label>
    <input type="text" id="instansi" name="instansi" value="<?php echo htmlspecialchars($pengalaman['instansi']); ?>" required>

    <label for="tahun">Tahun</label>
    <input type="text" id="tahun" name="tahun" value="<?php echo htmlspecialchars($pengalaman['tahun']); ?>" placeholder="Contoh: 2020 - 2022" required>

    <label for="deskripsi">Deskripsi Tugas</label>
    <textarea id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($pengalaman['deskripsi']); ?></textarea>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>