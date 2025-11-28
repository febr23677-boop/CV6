<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $deskripsi_diri = $_POST['deskripsi_diri'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $sosial_media = $_POST['sosial_media'];
    $foto_lama = $_POST['foto_lama'];

    $foto = $foto_lama;
    // Cek apakah ada file foto baru yang diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../uploads/";
        $foto_baru = basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto_baru;
        
        // Pindahkan file baru ke folder uploads
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $foto = $foto_baru;
            // Hapus foto lama jika file baru berhasil diupload dan namanya beda
            if ($foto_lama && $foto_lama != $foto && file_exists($target_dir . $foto_lama)) {
                unlink($target_dir . $foto_lama);
            }
        } 
    }

    $sql = "UPDATE identitas SET 
                nama_lengkap = ?,
                deskripsi_diri = ?,
                email = ?,
                telepon = ?,
                alamat = ?,
                sosial_media = ?,
                foto = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $nama_lengkap, $deskripsi_diri, $email, $telepon, $alamat, $sosial_media, $foto, $id);

    if ($stmt->execute()) {
        header("Location: identitas_form.php?status=sukses");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: identitas_form.php");
}
?>