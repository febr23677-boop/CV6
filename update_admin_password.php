<?php
include 'config.php';

$username = 'admin';
$password = 'admin';
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE admin SET password_hash = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $password_hash, $username);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Password for user 'admin' has been successfully updated to 'admin'. You can now login with this new password.";
    } else {
        echo "User 'admin' not found. No password was updated. Please check the 'username' in your 'admin' table.";
    }
} else {
    echo "Error updating password: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>