<?php
session_start();
require 'db_connect.php';
require 'rsa_helper.php'; // Keep this if you want to add RSA encryption/decryption later

// Check if input fields are set
if (!isset($_POST['user_input'], $_POST['password'])) {
    $_SESSION['error'] = "Please enter your username/email and password.";
    header("Location: index.php");
    exit;
}

// === OPTIONAL: Google reCAPTCHA verification ===
// Uncomment and replace 'YOUR_SECRET_KEY' with your actual secret key to enable
/*
$captcha = $_POST['g-recaptcha-response'] ?? '';
if (empty($captcha)) {
    $_SESSION['error'] = "Please verify you are not a robot.";
    header("Location: login.php");
    exit;
}

$secretKey = 'YOUR_SECRET_KEY'; // Replace this with your real secret key
$verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
$responseData = json_decode($verifyResponse);

if (!$responseData->success) {
    $_SESSION['error'] = "reCAPTCHA verification failed. Please try again.";
    header("Location: login.php");
    exit;
}
*/

// Sanitize and validate input
$user_input = trim($_POST['user_input']);
$password = $_POST['password'];

if (empty($user_input) || empty($password)) {
    $_SESSION['error'] = "Both fields are required.";
    header("Location: index.php");
    exit;
}

// Prepare SQL query: login via username or email
$sql = "SELECT id, username, email, password FROM register WHERE username = ? OR email = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ss", $user_input, $user_input);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user found
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Prevent session fixation
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login_time'] = time();

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit;
        }
    }
    $stmt->close();
}

// If login failed
$_SESSION['error'] = "Invalid username/email or password.";
header("Location: index.php");
exit;
?>
