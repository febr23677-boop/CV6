<?php 
include 'config.php'; 

if (!isset($_GET['id'])) {
    header("Location: index.php#artikel");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM artikel WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$artikel = $result->fetch_assoc();
$stmt->close();

if (!$artikel) {
    echo "Artikel tidak ditemukan.";
    exit;
}

$page_title = htmlspecialchars($artikel['judul']);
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
        .article-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .article-header img {
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        .article-content {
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

    <div class="article-container">
        <div class="article-header">
            <h1><?php echo htmlspecialchars($artikel['judul']); ?></h1>
            <p><small>Tanggal Terbit: <?php echo date("d F Y", strtotime($artikel['tanggal'])); ?></small></p>
            <?php if ($artikel['gambar']): ?>
                <img src="uploads/<?php echo htmlspecialchars($artikel['gambar']); ?>" alt="<?php echo htmlspecialchars($artikel['judul']); ?>">
            <?php endif; ?>
        </div>
        <div class="article-content">
            <?php echo nl2br($artikel['isi']); ?>
        </div>
        
        <a href="index.php#artikel" class="back-link">← Kembali ke Daftar Artikel</a>
    </div>

</body>
</html>
