<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$karya = [
    'id' => '',
    'judul' => '',
    'gambar' => '',
    'deskripsi' => '',
    'link' => '',
    'tanggal' => date('Y-m-d')
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM karya WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $karya = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Karya</h1>

<form action="karya_aksi.php" method="POST" enctype="multipart/form-data">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $karya['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($karya['gambar']); ?>">
    <?php endif; ?>
    
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($karya['judul']); ?>" required>
    
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($karya['deskripsi']); ?></textarea>

    <label for="link">Link Eksternal (Opsional)</label>
    <input type="text" id="link" name="link" value="<?php echo htmlspecialchars($karya['link']); ?>">

    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($karya['tanggal']); ?>" required>

    <label for="gambar">Gambar</label>
    <input type="file" id="gambar" name="gambar" <?php echo $is_edit ? '' : 'required'; ?>>
    <?php if ($is_edit): ?>
        <small>Kosongkan jika tidak ingin mengganti gambar.</small><br>
        <img src="../uploads/<?php echo htmlspecialchars($karya['gambar']); ?>" width="150" alt="Gambar saat ini">
    <?php endif; ?>
    <br><br>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>