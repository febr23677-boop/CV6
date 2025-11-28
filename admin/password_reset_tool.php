<?php
include '../config.php';

$username = 'admin';
$current_hash = '';
$new_hash_sql = '';

// Fetch current hash
$sql = "SELECT password_hash FROM admin WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 1) {
    $admin = $result->fetch_assoc();
    $current_hash = $admin['password_hash'];
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['new_password'])) {
    $new_password = $_POST['new_password'];
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $new_hash_sql = "UPDATE admin SET password_hash = '" . $new_hash . "' WHERE username = 'admin';";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Tool</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { font-family: sans-serif; margin: 2em; background: #f4f4f4; color: #333; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2, h3 { color: #0056b3; }
        p, code { background: #eee; padding: 10px; border-radius: 4px; border: 1px solid #ddd; }
        code { display: block; white-space: pre-wrap; word-wrap: break-word; }
        textarea { width: 100%; padding: 10px; min-height: 100px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background: #0056b3; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #004494; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Reset Tool for 'admin'</h2>
        
        <h3>Step 1: Current Stored Hash</h3>
        <p>The current password hash stored in the database for username 'admin' is:</p>
        <code><?php echo htmlspecialchars($current_hash); ?></code>
        <p>If this hash is incorrect or looks like a placeholder, it needs to be replaced.</p>

        <h3>Step 2: Generate New Password Hash</h3>
        <form method="POST" action="">
            <label for="new_password">Enter New Password:</label><br><br>
            <input type="text" id="new_password" name="new_password" required size="50">
            <br><br>
            <button type="submit">Generate SQL Command</button>
        </form>

        <?php if ($new_hash_sql): ?>
        <h3>Step 3: Execute SQL Command</h3>
        <p>A new hash has been generated. Please copy the SQL command below and run it in your database manager (e.g., phpMyAdmin) to update the password.</p>
        <textarea readonly><?php echo htmlspecialchars($new_hash_sql); ?></textarea>
        <p>After running this command, you should be able to log in with your new password.</p>
        <?php endif; ?>
    </div>
</body>
</html>
