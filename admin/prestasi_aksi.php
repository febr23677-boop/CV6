<?php
include '../config.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM prestasi WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: prestasi_list.php");
    exit;
}

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $penyelenggara = $_POST['penyelenggara'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];

    // Update
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE prestasi SET judul=?, penyelenggara=?, tahun=?, deskripsi=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $judul, $penyelenggara, $tahun, $deskripsi, $id);
    } 
    // Create
    else {
        $sql = "INSERT INTO prestasi (judul, penyelenggara, tahun, deskripsi) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssis", $judul, $penyelenggara, $tahun, $deskripsi);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: prestasi_list.php");
    exit;

} else {
    header("Location: prestasi_list.php");
    exit;
}
?>