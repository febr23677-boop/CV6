<?php
include '../config.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM pendidikan WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: pendidikan_list.php");
    exit;
}

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenjang = $_POST['jenjang'];
    $instansi = $_POST['instansi'];
    $jurusan = $_POST['jurusan'];
    $tahun_masuk = $_POST['tahun_masuk'];
    $tahun_lulus = $_POST['tahun_lulus'];
    $lokasi = $_POST['lokasi'];

    // Update
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE pendidikan SET jenjang=?, instansi=?, jurusan=?, tahun_masuk=?, tahun_lulus=?, lokasi=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiisi", $jenjang, $instansi, $jurusan, $tahun_masuk, $tahun_lulus, $lokasi, $id);
    } 
    // Create
    else {
        $sql = "INSERT INTO pendidikan (jenjang, instansi, jurusan, tahun_masuk, tahun_lulus, lokasi) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiis", $jenjang, $instansi, $jurusan, $tahun_masuk, $tahun_lulus, $lokasi);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: pendidikan_list.php");
    exit;

} else {
    header("Location: pendidikan_list.php");
    exit;
}
?>