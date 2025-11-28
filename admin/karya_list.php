<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Karya (Portofolio)</h1>

<a href="karya_form.php" class="btn">Tambah Karya Baru</a>

<table>
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM karya ORDER BY tanggal DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo '<td><img src="../uploads/' . htmlspecialchars($row['gambar']) . '" width="100"></td>';
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="karya_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="karya_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="4">Belum ada data karya.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
