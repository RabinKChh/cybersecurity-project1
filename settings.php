<?php
session_start();

// Regenerate session ID to prevent fixation
session_regenerate_id(true);

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

// Settings
$username = htmlspecialchars($_SESSION['username']);
$year = date('Y');

// DB connection
$host = 'localhost';
$db = 'cybersecurity';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("An error occurred. Please try again later.");
}

// Check if table exists
$check = $conn->query("SHOW TABLES LIKE 'register'");
if ($check->num_rows == 0) {
    error_log("Table 'register' does not exist in database '$db'.");
    die("System error: Database configuration issue.");
}

// Handle password change
$password_error = $password_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'])) {
    $new_password = $_POST['new_password'];

    // Password strength validation
    $strength = 0;
    if (strlen($new_password) >= 8) $strength += 25;
    if (preg_match('/[A-Z]/', $new_password)) $strength += 25;
    if (preg_match('/[a-z]/', $new_password)) $strength += 25;
    if (preg_match('/[0-9]/', $new_password)) $strength += 25;

    if ($strength < 75) {
        $password_error = 'Password is too weak. Use at least 8 characters, including uppercase, lowercase, and numbers.';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $sql = "UPDATE register SET password = ? WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $hashed_password, $username);
            if ($stmt->execute()) {
                $password_success = 'Password updated successfully.';
            } else {
                $password_error = 'Failed to update password. Please try again.';
            }
            $stmt->close();
        } else {
            error_log("Prepare failed: " . $conn->error);
            $password_error = 'An error occurred. Please try again later.';
        }
    }
}

// Handle email update (optional)
$email_error = $email_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_email'])) {
    $new_email = filter_var($_POST['new_email'], FILTER_SANITIZE_EMAIL);
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $email_error = 'Invalid email format.';
    } else {
        $sql = "UPDATE register SET email = ? WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $new_email, $username);
            if ($stmt->execute()) {
                $email_success = 'Email updated successfully.';
            } else {
                $email_error = 'Failed to update email. Please try again.';
            }
            $stmt->close();
        } else {
            error_log("Prepare failed: " . $conn->error);
            $email_error = 'An error occurred. Please try again later.';
        }
    }
}

// Render HTML
function renderHeader() {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | CyberSecure</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3f37c9;
            --accent: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --success: #4cc9f0;
            --danger: #f72585;
            --danger-dark: #d11a5e;
            --warning: #f8961e;
            --info: #560bad;
            --nav-bg: #0b3d91;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: var(--light); 
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }
        .cyber-element {
            position: absolute;
            opacity: 0.7;
            z-index: 0;
            animation: float 15s infinite ease-in-out;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        .shield {
            width: 60px;
            height: 60px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%234361ee"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11V11.99z"/></svg>') no-repeat;
            animation-delay: 0s;
        }
        .lock {
            width: 50px;
            height: 50px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%234895ef"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>') no-repeat;
            animation-delay: 2s;
        }
        .key {
            width: 40px;
            height: 40px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23f72585"><path d="M12.65 10C11.83 7.67 9.61 6 7 6c-3.31 0-6 2.69-6 6s2.69 6 6 6c2.61 0 4.83-1.67 5.65-4H17v4h4v-4h2v-4H12.65zM7 14c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg>') no-repeat;
            animation-delay: 4s;
        }
        .binary {
            position: absolute;
            color: rgba(255,255,255,0.05);
            font-family: monospace;
            font-size: 14px;
            user-select: none;
            animation: scroll 30s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateY(100vh); }
            100% { transform: translateY(-100%); }
        }
        .navbar {
            display: flex; justify-content: flex-start; align-items: center;
            gap: 1.5rem; background-color: var(--nav-bg);
            padding: 1rem 2rem; position: sticky; top: 0;
            z-index: 1000; box-shadow: var(--shadow-md);
        }
        .navbar a {
            padding: 0.75rem 1.5rem; text-decoration: none; color: white;
            font-weight: 600; border-radius: 6px; transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        .navbar a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        .navbar a:hover::before {
            left: 100%;
        }
        .navbar a:hover {
            background-color: var(--primary); transform: translateY(-2px); box-shadow: var(--shadow-sm);
        }
        .navbar a:last-child { background-color: var(--danger); margin-left: auto; }
        .navbar a:last-child:hover { background-color: var(--danger-dark); }
        .settings-container {
            max-width: 600px; margin: 3rem auto; padding: 2rem;
            background: rgba(255, 255, 255, 0.1); 
            border-radius: 16px; 
            box-shadow: var(--shadow-lg);
            text-align: center; 
            position: relative; 
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1;
            min-height: calc(100vh - 250px); /* Ensure footer stays at bottom */
        }
        .settings-container::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 8px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }
        .settings-container h2 {
            font-size: 1.8rem; margin-bottom: 1.5rem; color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .accordion-item {
            margin-bottom: 1rem; border: 1px solid var(--accent);
            border-radius: 8px; overflow: hidden;
            background: rgba(0,0,0,0.3);
        }
        .accordion-header {
            padding: 1rem; cursor: pointer; color: var(--light);
            font-weight: 600; font-size: 1.1rem;
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.2), rgba(72, 149, 239, 0.2));
            transition: var(--transition); position: relative;
        }
        .accordion-header:hover {
            background: linear-gradient(90deg, var(--primary), var(--accent));
            animation: glitch 0.3s linear;
        }
        @keyframes glitch {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(2px, -2px); }
            60% { transform: translate(-2px, -2px); }
            80% { transform: translate(2px, 2px); }
            100% { transform: translate(0); }
        }
        .accordion-content {
            max-height: 0; overflow: hidden; padding: 0 1rem;
            transition: max-height 0.3s ease, padding 0.3s ease;
            background: rgba(255,255,255,0.05);
        }
        .accordion-content.active {
            padding: 1rem; max-height: 400px; /* Adjust as needed */
        }
        .form-group {
            margin-bottom: 1.5rem; position: relative;
        }
        input[type="password"], input[type="text"], input[type="email"] {
            width: 100%; padding: 0.75rem 2.5rem 0.75rem 0.75rem;
            background: rgba(0,0,0,0.3); border: 1px solid var(--accent);
            border-radius: 6px; color: var(--light); font-size: 1rem;
            transition: var(--transition);
        }
        input[type="password"]:focus, input[type="text"]:focus, input[type="email"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(67, 97, 238, 0.3);
            outline: none;
        }
        .eye-btn {
            position: absolute; right: 10px; top: 50%;
            transform: translateY(-50%); background: none;
            border: none; color: var(--accent); font-size: 1.2rem;
            cursor: pointer; transition: var(--transition);
        }
        .eye-btn:hover {
            color: var(--primary);
            text-shadow: 0 0 10px rgba(67, 97, 238, 0.5);
        }
        .strength-container {
            margin-top: 0.5rem;
        }
        .strength-bar {
            height: 6px; background: rgba(255,255,255,0.1);
            border-radius: 3px; overflow: hidden;
        }
        .strength-fill {
            height: 100%; width: 0;
            background: linear-gradient(90deg, var(--danger), var(--warning), var(--success));
            transition: width 0.3s ease;
        }
        .password-strength {
            font-size: 0.9rem; color: var(--light); margin-top: 0.25rem;
        }
        .requirements {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 0.5rem; font-size: 0.8rem; color: var(--gray);
            margin-top: 0.5rem;
        }
        .requirement {
            display: flex; align-items: center; gap: 0.5rem;
        }
        .requirement.met {
            color: var(--success);
        }
        .requirement-icon {
            font-size: 0.8rem;
        }
        button {
            width: 100%; padding: 0.8rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; border-radius: 50px; color: white;
            font-weight: 600; font-size: 1rem; cursor: pointer;
            transition: var(--transition); box-shadow: var(--shadow-sm);
            position: relative; overflow: hidden;
        }
        button::after {
            content: ''; position: absolute; top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: translateX(-100%); transition: 0.6s;
        }
        button:hover::after {
            transform: translateX(100%);
        }
        button:hover {
            transform: translateY(-3px); box-shadow: var(--shadow-md);
        }
        .error, .success {
            padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem;
            text-align: center; font-weight: 500;
        }
        .error {
            background: rgba(247, 37, 133, 0.2);
            border: 1px solid var(--danger); color: var(--danger);
        }
        .success {
            background: rgba(76, 201, 240, 0.2);
            border: 1px solid var(--success); color: var(--success);
        }
        footer {
            text-align: center; padding: 2rem 0; color: rgba(255,255,255,0.6);
            background: rgba(0,0,0,0.2); margin-top: 3rem; font-size: 0.9rem;
            position: relative; z-index: 1;
        }
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 0.5rem; padding: 1rem; }
            .navbar a { width: 100%; text-align: center; margin: 0.25rem 0; }
            .navbar a:last-child { margin-left: 0; margin-top: 0.5rem; }
            .settings-container { margin: 1.5rem; padding: 1.5rem; }
            .requirements { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
HTML;

    // Generate floating cybersecurity elements
    echo '<div class="cyber-element shield" style="top: 20%; left: 10%;"></div>';
    echo '<div class="cyber-element lock" style="top: 60%; left: 85%;"></div>';
    echo '<div class="cyber-element key" style="top: 80%; left: 15%;"></div>';
    echo '<div class="cyber-element shield" style="top: 30%; left: 75%;"></div>';
    echo '<div class="cyber-element lock" style="top: 70%; left: 20%;"></div>';
    
    // Generate binary code animation in background
    for ($i = 0; $i < 20; $i++) {
        $left = rand(0, 90);
        $content = '';
        for ($j = 0; $j < 50; $j++) {
            $content .= rand(0, 1) . ' ';
        }
        echo '<div class="binary" style="left: '.$left.'vw; animation-delay: -'.rand(0, 30).'s;">'.$content.'</div>';
    }

    echo <<<HTML
<header class="navbar">
    <a href="dashboard.php">Home</a>
    <a href="profile.php">Profile</a>
    <a href="settings.php">Settings</a>
    <a href="logout.php">Logout</a>
</header>
HTML;
}

function renderSettings($password_success, $password_error, $email_success, $email_error) {
    echo <<<HTML
<main class="settings-container">
    <h2>Account Settings</h2>
    <div class="accordion-item">
        <div class="accordion-header" onclick="toggleAccordion(this)">Change Password</div>
        <div class="accordion-content">
HTML;
    
    if ($password_success) {
        echo '<div class="success">' . htmlspecialchars($password_success) . '</div>';
    }
    if ($password_error) {
        echo '<div class="error">' . htmlspecialchars($password_error) . '</div>';
    }
    
    echo <<<HTML
            <form method="POST">
                <div class="form-group">
                    <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
                    <button type="button" class="eye-btn" onclick="togglePassword()">👁️</button>
                </div>
                <div class="strength-container">
                    <div class="strength-bar">
                        <div class="strength-fill"></div>
                    </div>
                    <div class="password-strength">Password Strength</div>
                    <div class="requirements">
                        <div class="requirement"><span class="requirement-icon">✔</span> At least 8 characters</div>
                        <div class="requirement"><span class="requirement-icon">✔</span> Contains uppercase</div>
                        <div class="requirement"><span class="requirement-icon">✔</span> Contains lowercase</div>
                        <div class="requirement"><span class="requirement-icon">✔</span> Contains numbers</div>
                    </div>
                </div>
                <button type="submit">Update Password</button>
            </form>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header" onclick="toggleAccordion(this)">Update Email</div>
        <div class="accordion-content">
HTML;
    
    if ($email_success) {
        echo '<div class="success">' . htmlspecialchars($email_success) . '</div>';
    }
    if ($email_error) {
        echo '<div class="error">' . htmlspecialchars($email_error) . '</div>';
    }
    
    echo <<<HTML
            <form method="POST">
                <div class="form-group">
                    <input type="email" name="new_email" placeholder="New Email" required>
                </div>
                <button type="submit">Update Email</button>
            </form>
        </div>
    </div>
</main>
HTML;
}

function renderFooter($year) {
    echo <<<HTML
<footer>
    © $year CyberSecure • All rights reserved • Protecting your digital life
</footer>
<script>
    // Accordion Toggle
    function toggleAccordion(header) {
        const content = header.nextElementSibling;
        const isActive = content.classList.contains('active');
        document.querySelectorAll('.accordion-content').forEach(item => {
            item.classList.remove('active');
            item.style.maxHeight = '0';
            item.style.padding = '0 1rem';
        });
        if (!isActive) {
            content.classList.add('active');
            content.style.maxHeight = content.scrollHeight + 'px';
            content.style.padding = '1rem';
        }
    }

    // Password Toggle
    function togglePassword() {
        const passwordInput = document.getElementById('new_password');
        const eyeBtn = document.querySelector('.eye-btn');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeBtn.textContent = '🙈';
        } else {
            passwordInput.type = 'password';
            eyeBtn.textContent = '👁️';
        }
    }

    // Password Strength
    const passwordInput = document.querySelector('input[name="new_password"]');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthFill = document.querySelector('.strength-fill');
            const strengthText = document.querySelector('.password-strength');
            const requirements = document.querySelectorAll('.requirement');

            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;

            strengthFill.style.width = strength + '%';
            strengthText.textContent = strength < 50 ? 'Weak' : strength < 75 ? 'Medium' : 'Strong';
            strengthText.style.color = strength < 50 ? '#f72585' : strength < 75 ? '#f8961e' : '#4cc9f0';

            requirements.forEach(req => {
                const text = req.textContent.toLowerCase();
                if (
                    (text.includes('8 characters') && password.length >= 8) ||
                    (text.includes('uppercase') && /[A-Z]/.test(password)) ||
                    (text.includes('lowercase') && /[a-z]/.test(password)) ||
                    (text.includes('numbers') && /[0-9]/.test(password))
                ) {
                    req.classList.add('met');
                } else {
                    req.classList.remove('met');
                }
            });
        });
    }
</script>
</body>
</html>
HTML;
}

// Render Page
renderHeader();
renderSettings($password_success, $password_error, $email_success, $email_error);
renderFooter($year);
$conn->close();
?>