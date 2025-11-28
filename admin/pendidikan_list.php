<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Pendidikan</h1>

<a href="pendidikan_form.php" class="btn">Tambah Pendidikan Baru</a>

<table>
    <thead>
        <tr>
            <th>Jenjang</th>
            <th>Institusi</th>
            <th>Jurusan</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM pendidikan ORDER BY tahun_lulus DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['jenjang']) . "</td>";
                echo "<td>" . htmlspecialchars($row['instansi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jurusan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tahun_masuk']) . " - " . htmlspecialchars($row['tahun_lulus']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="pendidikan_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="pendidikan_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="5">Belum ada data pendidikan.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
