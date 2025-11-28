<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$artikel = [
    'id' => '',
    'judul' => '',
    'isi' => '',
    'gambar' => '',
    'tanggal' => date('Y-m-d')
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM artikel WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $artikel = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tulis'; ?> Artikel</h1>

<form action="artikel_aksi.php" method="POST" enctype="multipart/form-data">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $artikel['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($artikel['gambar']); ?>">
    <?php endif; ?>
    
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($artikel['judul']); ?>" required>
    
    <label for="isi">Isi Artikel</label>
    <textarea id="isi" name="isi" rows="15" required><?php echo htmlspecialchars($artikel['isi']); ?></textarea>

    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($artikel['tanggal']); ?>" required>

    <label for="gambar">Gambar Unggulan</label>
    <input type="file" id="gambar" name="gambar">
    <?php if ($is_edit && $artikel['gambar']): ?>
        <small>Kosongkan jika tidak ingin mengganti gambar.</small><br>
        <img src="../uploads/<?php echo htmlspecialchars($artikel['gambar']); ?>" width="150" alt="Gambar saat ini">
    <?php endif; ?>
    <br><br>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Terbitkan'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>