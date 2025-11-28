<?php 
include 'partials/header.php'; 
include '../config.php';

// Fetch existing data
$sql = "SELECT * FROM identitas WHERE id = 1";
$result = $conn->query($sql);
$identitas = $result->fetch_assoc();

?>

<h1>Edit Identitas</h1>

<?php
if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    echo '<p style="color: #00AFFF;">Data identitas berhasil diperbarui.</p>';
}
?>

<form action="identitas_aksi.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $identitas['id']; ?>">
    
    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($identitas['nama_lengkap']); ?>" required>
    
    <label for="deskripsi_diri">Deskripsi Diri</label>
    <textarea id="deskripsi_diri" name="deskripsi_diri" rows="5" required><?php echo htmlspecialchars($identitas['deskripsi_diri']); ?></textarea>
    
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($identitas['email']); ?>" required>

    <label for="telepon">Telepon</label>
    <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($identitas['telepon']); ?>" required>

    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="<?php echo htmlspecialchars($identitas['alamat']); ?>" required>

    <label for="sosial_media">Sosial Media (JSON)</label>
    <textarea id="sosial_media" name="sosial_media" rows="3" required><?php echo htmlspecialchars($identitas['sosial_media']); ?></textarea>
    <small>Contoh: {"linkedin":"url_linkedin", "github":"url_github"}</small>

    <label for="foto">Foto Profil</label>
    <input type="file" id="foto" name="foto">
    <small>Kosongkan jika tidak ingin mengganti foto. Foto saat ini: <?php echo htmlspecialchars($identitas['foto']); ?></small>
    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($identitas['foto']); ?>">
    <br><br>
    <img src="../uploads/<?php echo htmlspecialchars($identitas['foto']); ?>" width="150" alt="Foto saat ini">
    <br><br>

    <button type="submit" class="btn">Simpan Perubahan</button>
</form>

<?php include 'partials/footer.php'; ?>