<?php 
include 'partials/header.php'; 
include '../config.php';

// Fetch existing data
$sql = "SELECT * FROM video_background WHERE id = 1";
$result = $conn->query($sql);
$video = $result->fetch_assoc();
if (!$video) {
    // If no record exists, create a placeholder
    $conn->query("INSERT INTO video_background (id, video_type, video_path, is_active) VALUES (1, 'local', '', 1)");
    $result = $conn->query($sql);
    $video = $result->fetch_assoc();
}

?>

<h1>Edit Video Background</h1>

<?php
if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    echo '<p style="color: #00AFFF;">Video background berhasil diperbarui.</p>';
}
?>

<form action="video_aksi.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
    
    <label for="video_type">Tipe Video</label>
    <select id="video_type" name="video_type">
        <option value="local" <?php echo ($video['video_type'] == 'local') ? 'selected' : ''; ?>>Video Lokal</option>
        <option value="youtube" <?php echo ($video['video_type'] == 'youtube') ? 'selected' : ''; ?>>Embed YouTube</option>
    </select>

    <label for="video_path">Path Video / URL YouTube</label>
    <input type="text" id="video_path" name="video_path" value="<?php echo htmlspecialchars($video['video_path']); ?>" placeholder="Contoh: video.mp4 atau link embed YouTube">

    <label for="video_file">Upload Video Lokal Baru</label>
    <input type="file" id="video_file" name="video_file">
    <small>Kosongkan jika tidak ingin mengganti video lokal. Jika diisi, akan menimpa path video di atas dengan nama file baru.</small>
    <br><br>

    <label for="is_active">Status</label>
    <select id="is_active" name="is_active">
        <option value="1" <?php echo ($video['is_active'] == 1) ? 'selected' : ''; ?>>Aktif</option>
        <option value="0" <?php echo ($video['is_active'] == 0) ? 'selected' : ''; ?>>Tidak Aktif</option>
    </select>
    <br><br>

    <button type="submit" class="btn">Simpan Perubahan</button>
</form>

<?php include 'partials/footer.php'; ?>