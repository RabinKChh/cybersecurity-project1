<?php
session_start();

// Regenerate session ID to prevent fixation
session_regenerate_id(true);

// Redirect to login if not authenticated
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

// Settings
$username = htmlspecialchars($_SESSION['username']);
$today = date('M j, Y');
$year = date('Y');

// Optional: Fetch last login from DB (uncomment if `last_login` column exists)
// $conn = new mysqli('localhost', 'root', '', 'cybersecurity');
// if ($conn->connect_error) {
//     error_log("Database connection failed: " . $conn->connect_error);
//     $last_login = $today;
// } else {
//     $sql = "SELECT last_login FROM register WHERE username = ?";
//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("s", $username);
//     $stmt->execute();
//     $stmt->bind_result($db_last_login);
//     if ($stmt->fetch()) {
//         $last_login = $db_last_login ? date('M j, Y', strtotime($db_last_login)) : $today;
//     } else {
//         $last_login = $today;
//     }
//     $stmt->close();
//     $conn->close();
// }
// Fallback to static value
$last_login = $today;

// ========== HEADER FUNCTION ==========
function renderHeader() {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CyberSecure</title>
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

        .shield, .lock, .key {
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .shield {
            width: 60px;
            height: 60px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%234361ee" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11V11.99z"/></svg>');
        }

        .lock {
            width: 50px;
            height: 50px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%234895ef" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>');
        }

        .key {
            width: 40px;
            height: 40px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="%23f72585" viewBox="0 0 24 24"><path d="M12.65 10C11.83 7.67 9.61 6 7 6c-3.31 0-6 2.69-6 6s2.69 6 6 6c2.61 0 4.83-1.67 5.65-4H17v4h4v-4h2v-4H12.65zM7 14c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg>');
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

        .dashboard-container {
            max-width: 1100px;
            margin: 3rem auto;
            padding: 2rem;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            backdrop-filter: blur(8px);
            position: relative;
            z-index: 1;
        }

        .user-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            font-size: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: var(--shadow-md);
        }

        .dashboard-container h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .action-buttons {
            margin-top: 1.5rem;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .action-btn {
            background: var(--primary);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .action-btn:hover {
            background: var(--accent);
        }

        .stats-container {
            margin-top: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 1rem;
            color: var(--light);
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            font-size: 1.5rem;
            font-weight: bold;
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
            .dashboard-container { margin: 1.5rem; padding: 1.5rem; }
        }
    </style>
</head>
<body>
HTML;

    // Floating elements
    echo '<div class="cyber-element shield" style="top: 20%; left: 10%;"></div>';
    echo '<div class="cyber-element lock" style="top: 60%; left: 85%;"></div>';
    echo '<div class="cyber-element key" style="top: 80%; left: 15%;"></div>';
    echo '<div class="cyber-element shield" style="top: 30%; left: 75%;"></div>';
    echo '<div class="cyber-element lock" style="top: 70%; left: 20%;"></div>';

    for ($i = 0; $i < 15; $i++) {
        $left = rand(0, 90);
        $content = '';
        for ($j = 0; $j < 30; $j++) {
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

// ========== FOOTER FUNCTION ==========
function renderFooter($year) {
    echo <<<HTML
<footer>
    © $year CyberSecure • All rights reserved • Protecting your digital life
</footer>
</body>
</html>
HTML;
}

// ========== DASHBOARD CONTENT ==========
function renderDashboard($username, $last_login) {
    echo <<<HTML
<main class="dashboard-container">
    <div class="user-icon">👤</div>
    <h2>Welcome, $username!</h2>
    <p>You are securely logged in. Feel free to manage your account.</p>

    <div class="action-buttons">
        <a href="profile.php" class="action-btn">View Profile</a>
        <a href="settings.php" class="action-btn">Account Settings</a>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Account Status</h3>
            <p>Active</p>
        </div>
        <div class="stat-card">
            <h3>Last Login</h3>
            <p>$last_login</p>
        </div>
        <div class="stat-card">
            <h3>Security Level</h3>
            <p>High</p>
        </div>
    </div>
</main>
HTML;
}

// ===== RENDER ENTIRE PAGE =====
renderHeader();
renderDashboard($username, $last_login);
renderFooter($year);
?>