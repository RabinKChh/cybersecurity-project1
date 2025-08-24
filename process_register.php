<?php
session_start();

// Include your DB connection and RSA helper
require 'db_connect.php';
require 'rsa_helper.php';  // Your RSA functions file

// Your Google reCAPTCHA secret key
$secretKey = "6LclulkrAAAAAEhvhtMT5JylloYAhzntCUio72BH";

// Check required POST fields
if (!isset($_POST['username'], $_POST['email'], $_POST['password'], $_POST['g-recaptcha-response'])) {
    $_SESSION['error'] = "Please complete all required fields.";
    header("Location: register.php");
    exit;
}

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$captcha = $_POST['g-recaptcha-response'];

// 1. Verify Google reCAPTCHA response
$verifyUrl = "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}";
$response = file_get_contents($verifyUrl);
$responseData = json_decode($response);

if (!$responseData || !$responseData->success) {
    $_SESSION['error'] = "CAPTCHA verification failed.";
    header("Location: register.php");
    exit;
}

// 2. Validate username (allow email or alphanumeric with underscores, 3-220 chars)
if (!preg_match('/^[a-zA-Z0-9_]{3,220}$/', $username) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Username must be 3-220 alphanumeric characters/underscores or a valid email.";
    header("Location: register.php");
    exit;
}

// 3. Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email address format.";
    header("Location: register.php");
    exit;
}

// 4. Validate password strength (at least 8 chars, uppercase, lowercase, number, special char)
$passwordErrors = [];

if (strlen($password) < 8) {
    $passwordErrors[] = "Password must be at least 8 characters long.";
}
if (!preg_match('/[A-Z]/', $password)) {
    $passwordErrors[] = "Password must include at least one uppercase letter.";
}
if (!preg_match('/[a-z]/', $password)) {
    $passwordErrors[] = "Password must include at least one lowercase letter.";
}
if (!preg_match('/[0-9]/', $password)) {
    $passwordErrors[] = "Password must include at least one number.";
}
if (!preg_match('/[^A-Za-z0-9]/', $password)) {
    $passwordErrors[] = "Password must include at least one special character.";
}

if (!empty($passwordErrors)) {
    $_SESSION['error'] = implode(' ', $passwordErrors);
    header("Location: register.php");
    exit;
}

// 5. Check if username or email already exists
$stmt = $conn->prepare("SELECT id FROM register WHERE username = ? OR email = ?");
if (!$stmt) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    header("Location: register.php");
    exit;
}

$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Username or email already exists.";
    $stmt->close();
    header("Location: register.php");
    exit;
}
$stmt->close();

// 6. Hash the password securely with bcrypt
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// 7. (Optional) Load public key if you want to store or use RSA (not for password hash)
$publicKeyPath = __DIR__ . "/keys/public_key.pem";
$publicKey = file_exists($publicKeyPath) ? file_get_contents($publicKeyPath) : null;

// 8. Insert new user record
$stmt = $conn->prepare("INSERT INTO register (username, email, password, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
    $_SESSION['error'] = "Database error: " . $conn->error;
    header("Location: register.php");
    exit;
}

$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful! You can now login.";
    $stmt->close();
    header("Location: index.php");  // Redirect to login page
    exit;
} else {
    $_SESSION['error'] = "Error during registration: " . $stmt->error;
    $stmt->close();
    header("Location: register.php");
    exit;
}
?>
