<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Pengalaman</h1>

<a href="pengalaman_form.php" class="btn">Tambah Pengalaman Baru</a>

<table>
    <thead>
        <tr>
            <th>Posisi</th>
            <th>Instansi</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM pengalaman ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['posisi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['instansi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tahun']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="pengalaman_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="pengalaman_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="4">Belum ada data pengalaman.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
