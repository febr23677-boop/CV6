<?php 
include 'partials/header.php'; 
include '../config.php';

$is_edit = isset($_GET['id']);
$skill = [
    'id' => '',
    'nama_skill' => '',
    'level' => 'basic'
];

if ($is_edit) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM skill WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $skill = $result->fetch_assoc();
    $stmt->close();
}
?>

<h1><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Skill</h1>

<form action="skill_aksi.php" method="POST">
    <?php if ($is_edit): ?>
        <input type="hidden" name="id" value="<?php echo $skill['id']; ?>">
    <?php endif; ?>
    
    <label for="nama_skill">Nama Skill</label>
    <input type="text" id="nama_skill" name="nama_skill" value="<?php echo htmlspecialchars($skill['nama_skill']); ?>" required>
    
    <label for="level">Level</label>
    <select id="level" name="level">
        <option value="basic" <?php echo ($skill['level'] == 'basic') ? 'selected' : ''; ?>>Basic</option>
        <option value="intermediate" <?php echo ($skill['level'] == 'intermediate') ? 'selected' : ''; ?>>Intermediate</option>
        <option value="advanced" <?php echo ($skill['level'] == 'advanced') ? 'selected' : ''; ?>>Advanced</option>
    </select>
    <br><br>

    <button type="submit" name="submit" class="btn"><?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah'; ?></button>
</form>

<?php include 'partials/footer.php'; ?>