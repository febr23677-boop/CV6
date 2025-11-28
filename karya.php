<?php 
include 'config.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php#karya");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM karya WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$karya = $result->fetch_assoc();
$stmt->close();

if (!$karya) {
    echo "Data karya tidak ditemukan.";
    exit;
}

$page_title = htmlspecialchars($karya['judul']);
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
        .detail-header img {
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        .detail-header h1 {
            color: var(--accent-glow);
        }
        .detail-content {
            line-height: 1.7;
            font-size: 1.1rem;
        }
        .back-link, .external-link {
            display: inline-block;
            margin-top: 30px;
            color: var(--accent-glow);
            text-decoration: none;
            border: 1px solid var(--accent-glow);
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        .external-link {
            margin-left: 15px;
            background-color: var(--accent-glow);
            color: #fff;
        }
        .back-link:hover, .external-link:hover {
            background-color: var(--accent-glow);
            color: #fff;
        }
    </style>
</head>
<body class="dark-mode">

    <div class="detail-container">
        <div class="detail-header">
            <h1><?php echo htmlspecialchars($karya['judul']); ?></h1>
            <p><small>Tanggal Proyek: <?php echo date("d F Y", strtotime($karya['tanggal'])); ?></small></p>
            <?php if ($karya['gambar']): ?>
                <img src="uploads/<?php echo htmlspecialchars($karya['gambar']); ?>" alt="<?php echo htmlspecialchars($karya['judul']); ?>">
            <?php endif; ?>
        </div>
        <div class="detail-content">
            <p><?php echo nl2br(htmlspecialchars($karya['deskripsi'])); ?></p>
        </div>
        
        <a href="index.php#karya" class="back-link">← Kembali</a>
        <?php if ($karya['link']): ?>
            <a href="<?php echo htmlspecialchars($karya['link']); ?>" class="external-link" target="_blank">Lihat Proyek ↗</a>
        <?php endif; ?>
    </div>

</body>
</html>
