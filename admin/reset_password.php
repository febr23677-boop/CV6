<?php
include '../config.php';

// The password you want to set
$new_password = 'admin';

// Generate the password hash
$password_hash = password_hash($new_password, PASSWORD_BCRYPT);

// SQL to update the admin password
$sql = "UPDATE admin SET password_hash = ? WHERE username = 'admin'";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("s", $password_hash);

if ($stmt->execute()) {
    echo "<h1>Password Reset Successful</h1>";
    echo "<p>The password for the user '<b>admin</b>' has been reset to '<b>admin</b>'.</p>";
    echo "<p>You should now be able to log in using these credentials.</p>";
    echo "<p style='color:red; font-weight:bold;'>SECURITY WARNING: Please delete this file (reset_password.php) from your server immediately!</p>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>Could not reset the password. Error: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();
?>
