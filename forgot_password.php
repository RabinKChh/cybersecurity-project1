<?php
session_start();

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// DATABASE CONNECTION
$conn = new mysqli('localhost', 'root', '', 'cybersecurity');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $message = "Please enter a valid email.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare("SELECT id, username FROM register WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userId = $user['id'];
            $username = $user['username'];

            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

            $update = $conn->prepare("UPDATE register SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
            $update->bind_param("ssi", $token, $expiry, $userId);
            $update->execute();

            $resetLink = "http://localhost/cybersecurity/reset_password.php?token=" . urlencode($token);

            if (sendResetEmail($email, $username, $resetLink)) {
                $message = "Reset link sent to your email.";
                $messageType = "success";
            } else {
                $message = "Failed to send email. Please check SMTP settings or your internet connection.";
                $messageType = "error";
            }
        } else {
            // Always show this message to avoid email enumeration
            $message = "If the email exists, a reset link was sent.";
            $messageType = "success";
        }
        $stmt->close();
    }
}

function sendResetEmail($email, $username, $link) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rabinchhatkuli@gmail.com';
        $mail->Password = 'eawsywqkqymbgbth'; // Your Gmail App Password (no spaces)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('rabinchhatkuli@gmail.com', 'Cybersecurity App');
        $mail->addAddress($email, $username);

        $mail->isHTML(true);
        $mail->Subject = 'Reset Password Request';
        $mail->Body = "
            <h3>Hello, $username</h3>
            <p>Click the link below to reset your password:</p>
            <a href='$link'>$link</a>
            <p>This link expires in 1 hour.</p>
        ";

        return $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            width: 400px;
            box-sizing: border-box;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .success {
            color: green;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>🔐 Forgot Password</h2>
        <?php if ($message): ?>
            <p class="<?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="post" novalidate>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
            <button type="submit">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
