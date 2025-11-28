<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Prestasi</h1>

<a href="prestasi_form.php" class="btn">Tambah Prestasi Baru</a>

<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penyelenggara</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM prestasi ORDER BY tahun DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['penyelenggara']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tahun']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="prestasi_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="prestasi_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="4">Belum ada data prestasi.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
