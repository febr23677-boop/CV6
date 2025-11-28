<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Skill</h1>

<a href="skill_form.php" class="btn">Tambah Skill Baru</a>

<table>
    <thead>
        <tr>
            <th>Nama Skill</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM skill ORDER BY nama_skill ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['nama_skill']) . "</td>";
                echo "<td>" . htmlspecialchars($row['level']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="skill_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="skill_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="3">Belum ada data skill.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
