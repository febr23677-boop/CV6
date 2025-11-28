<?php 
include 'config.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php#pendidikan");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM pendidikan WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pendidikan = $result->fetch_assoc();
$stmt->close();

if (!$pendidikan) {
    echo "Data pendidikan tidak ditemukan.";
    exit;
}

$page_title = htmlspecialchars($pendidikan['instansi']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .detail-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .detail-header h1 {
            color: var(--accent-glow);
        }
        .detail-content {
            line-height: 1.7;
            font-size: 1.1rem;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: var(--accent-glow);
            text-decoration: none;
        }
    </style>
</head>
<body class="dark-mode">

    <div class="detail-container">
        <div class="detail-header">
            <h1><?php echo htmlspecialchars($pendidikan['instansi']); ?></h1>
            <p><strong><?php echo htmlspecialchars($pendidikan['jenjang']); ?> - <?php echo htmlspecialchars($pendidikan['jurusan']); ?></strong></p>
            <p><small>Tahun: <?php echo htmlspecialchars($pendidikan['tahun_masuk']); ?> - <?php echo htmlspecialchars($pendidikan['tahun_lulus']); ?></small></p>
        </div>
        <hr style="border-color: var(--surface-dark);">
        <div class="detail-content">
            <p><strong>Lokasi:</strong> <?php echo htmlspecialchars($pendidikan['lokasi']); ?></p>
            <!-- Bisa ditambahkan deskripsi detail jika ada di database -->
        </div>
        
        <a href="index.php#pendidikan" class="back-link">← Kembali ke Halaman Utama</a>
    </div>

</body>
</html>
