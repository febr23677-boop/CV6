<?php 
include 'partials/header.php'; 
include '../config.php';
?>

<h1>Manajemen Artikel</h1>

<a href="artikel_form.php" class="btn">Tulis Artikel Baru</a>

<table>
    <thead>
        <tr>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT id, judul, tanggal FROM artikel ORDER BY tanggal DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                echo '<td class="action-links">';
                echo '<a href="artikel_form.php?id=' . $row['id'] . '">Edit</a>';
                echo '<a href="artikel_aksi.php?action=delete&id=' . $row['id'] . '" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            }
        } else {
            echo '<tr><td colspan="3">Belum ada data artikel.</td></tr>';
        }
        ?>
    </tbody>
</table>

<?php include 'partials/footer.php'; ?>
