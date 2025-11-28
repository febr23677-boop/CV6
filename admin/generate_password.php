<?php
$message = "";
if (isset($_POST['password'])) {
    include '../config.php';

    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $username = 'admin';

    $sql = "UPDATE admin SET password_hash = ? WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $password_hash, $username);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $message = "<h2>Success!</h2><p>Password for user '<b>admin</b>' has been updated.</p><p>You can now <a href='index.php'>log in</a> with your new password.</p>";
        } else {
            $message = "<h2>Error!</h2><p>User 'admin' not found in the database. No changes were made.</p>";
        }
    } else {
        $message = "<h2>Database Error!</h2><p>An error occurred while updating the password: " . $stmt->error . "</p>";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Password Reset Tool</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: var(--surface-dark); padding: 40px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.5); width: 400px; text-align: center; }
        h2 { color: var(--accent-glow); }
        p { margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid var(--accent-glow); background: var(--bg-dark); color: var(--primary-text-dark); border-radius: 5px; }
        button { width: 100%; padding: 10px; border: none; background: var(--accent-glow); color: var(--primary-text-dark); border-radius: 5px; cursor: pointer; }
        a { color: var(--accent-glow); }
        .message-box { margin-top: 20px; padding: 15px; border-radius: 5px; background-color: #333; border: 1px solid var(--accent-glow); }
    </style>
</head>
<body class="dark-mode">
    <div class="container">
        <h2>Admin Password Reset</h2>
        <?php if (!empty($message)): ?>
            <div class="message-box"><?php echo $message; ?></div>
        <?php else: ?>
            <p>Enter a new password for the '<b>admin</b>' account below. This will directly update the database.</p>
            <form action="generate_password.php" method="POST">
                <input type="text" name="password" placeholder="Enter new password" required>
                <button type="submit">Set New Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>