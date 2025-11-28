<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $video_type = $_POST['video_type'];
    $video_path = $_POST['video_path']; // Path/URL dari input teks
    $is_active = $_POST['is_active'];

    // Cek apakah ada file video baru yang diupload
    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == 0) {
        $target_dir = "../uploads/";
        $video_baru = basename($_FILES["video_file"]["name"]);
        $target_file = $target_dir . $video_baru;
        
        // Pindahkan file baru ke folder uploads
        if (move_uploaded_file($_FILES["video_file"]["tmp_name"], $target_file)) {
            // Jika berhasil diupload, path video diisi dengan nama file baru
            $video_path = $video_baru;
        } 
    }

    $sql = "UPDATE video_background SET 
                video_type = ?,
                video_path = ?,
                is_active = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $video_type, $video_path, $is_active, $id);

    if ($stmt->execute()) {
        header("Location: video_form.php?status=sukses");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: video_form.php");
}
?>