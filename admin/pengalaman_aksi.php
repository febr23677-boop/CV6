<?php
include '../config.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM pengalaman WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: pengalaman_list.php");
    exit;
}

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $posisi = $_POST['posisi'];
    $instansi = $_POST['instansi'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];

    // Update
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE pengalaman SET posisi=?, instansi=?, tahun=?, deskripsi=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $posisi, $instansi, $tahun, $deskripsi, $id);
    } 
    // Create
    else {
        $sql = "INSERT INTO pengalaman (posisi, instansi, tahun, deskripsi) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $posisi, $instansi, $tahun, $deskripsi);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: pengalaman_list.php");
    exit;

} else {
    header("Location: pengalaman_list.php");
    exit;
}
?>