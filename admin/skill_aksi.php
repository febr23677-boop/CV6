<?php
include '../config.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM skill WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: skill_list.php");
    exit;
}

// Handle Create and Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_skill = $_POST['nama_skill'];
    $level = $_POST['level'];

    // Update
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE skill SET nama_skill=?, level=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $nama_skill, $level, $id);
    } 
    // Create
    else {
        $sql = "INSERT INTO skill (nama_skill, level) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nama_skill, $level);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: skill_list.php");
    exit;

} else {
    header("Location: skill_list.php");
    exit;
}
?>