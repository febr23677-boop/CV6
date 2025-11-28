<?php
include '../config.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];

    // First, get the filename to delete the file
    $sql_select = "SELECT gambar FROM karya WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    if ($row = $result->fetch_assoc()) {
        $file_to_delete = '../uploads/' . $row['gambar'];
        if (file_exists($file_to_delete)) {
            unlink($file_to_delete);
        }
    }
    $stmt_select->close();

    // Then, delete the record from DB
    $sql_delete = "DELETE FROM karya WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    $stmt_delete->execute();
    $stmt_delete->close();

    header("Location: karya_list.php");
    exit;
}

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];
    $tanggal = $_POST['tanggal'];

    // Update
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $gambar = $_POST['gambar_lama'];

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $target_dir = "../uploads/";
            $gambar_baru = basename($_FILES["gambar"]["name"]);
            $target_file = $target_dir . $gambar_baru;
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $gambar = $gambar_baru;
                if ($_POST['gambar_lama'] && file_exists($target_dir . $_POST['gambar_lama'])) {
                    unlink($target_dir . $_POST['gambar_lama']);
                }
            }
        }

        $sql = "UPDATE karya SET judul=?, deskripsi=?, link=?, tanggal=?, gambar=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $judul, $deskripsi, $link, $tanggal, $gambar, $id);
    } 
    // Create
    else {
        $gambar = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $target_dir = "../uploads/";
            $gambar = basename($_FILES["gambar"]["name"]);
            $target_file = $target_dir . $gambar;
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
        }

        $sql = "INSERT INTO karya (judul, deskripsi, link, tanggal, gambar) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $judul, $deskripsi, $link, $tanggal, $gambar);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: karya_list.php");
    exit;
}
?>