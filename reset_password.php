<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'cybersecurity');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$token = $_GET['token'] ?? '';
$message = '';

if (!empty($token)) {
    $stmt = $conn->prepare("SELECT * FROM register WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $message = "❌ Invalid or expired token. Try requesting a new link.";
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = $_POST['new_password'];
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            $update = $conn->prepare("UPDATE register SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = ?");
            $update->bind_param("ss", $hashedPassword, $token);
            $update->execute();

            if ($update->affected_rows > 0) {
                $message = "✅ Password successfully updated. You can now <a href='index.php'>log in</a>.";
            } else {
                $message = "❌ Could not update password. Try again.";
            }
        }
    }
} else {
    $message = "❗ Missing token in URL.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-box { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 10px rgba(0,0,0,0.2); width: 400px; }
        input[type="password"] { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .message { margin-top: 15px; font-weight: bold; color: red; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>🔒 Reset Password</h2>

        <?php if (!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <?php if (empty($message) || str_contains($message, 'updated') === false): ?>
            <form method="post">
                <label>New Password:</label>
                <input type="password" name="new_password" required>
                <button type="submit">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
