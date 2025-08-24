<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery added -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- ========== Cyber Themed Background ========== -->
    <div class="cyber-bg">
        <div class="circuit-lines"></div>
        <div class="matrix-rain" id="matrix"></div>
        <div class="security-icons" id="icons"></div>
        <div class="particles" id="particles"></div>
    </div>

    <!-- ========== Login Container ========== -->
    <div class="container">
        <div class="login-box">
            <h2>🔐 SECURE LOGIN</h2>

            <!-- Display session error/success (optional) -->
            <?php
                session_start();
                if (isset($_SESSION['error'])) {
                    echo '<div class="error">'.$_SESSION['error'].'</div>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<div class="success">'.$_SESSION['success'].'</div>';
                    unset($_SESSION['success']);
                }
            ?>

            <!-- Login Form -->
            <form action="process_login.php" method="post">
                <div class="form-group">
                    <input type="text" name="user_input" placeholder="👤 Username or Email" required>
                </div>

                <div class="form-group password-group">
                <input type="password" name="password" placeholder="🔑 Password" required>
                <span class="fa fa-fw fa-eye field-icon toggle-password"></span>
            </div>

                <!-- reCAPTCHA Widget -->
                <div class="g-recaptcha" data-sitekey="6LclulkrAAAAAGfRk90shYz2K-eafmoWEX2EgzzR"></div>

                <button type="submit">LOGIN</button>

                <div class="forgot-password">
                    <a href="forgot_password.php" class="cyber-forgot-link">Forgot Password?</a>
                </div>
            </form>

            <div class="register-link">
                Don't have an account? <a href="register.php">Register Here</a>
            </div>
        </div>
    </div>

    <!-- ========== JavaScript Animations ========== -->
    <script>
        // Matrix Rain
        function createMatrixRain() {
            const matrix = document.getElementById('matrix');
            const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';

            function createColumn() {
                const column = document.createElement('div');
                column.className = 'matrix-column';
                column.style.left = Math.random() * 100 + '%';
                column.style.animationDuration = (Math.random() * 3 + 2) + 's';

                let text = '';
                for (let i = 0; i < 20; i++) {
                    text += chars[Math.floor(Math.random() * chars.length)] + '\n';
                }

                column.textContent = text;
                matrix.appendChild(column);

                setTimeout(() => {
                    column.remove();
                }, 5000);
            }

            setInterval(createColumn, 200);
        }

        // Security Icons
        function createSecurityIcons() {
            const container = document.getElementById('icons');
            const icons = ['🔒', '🛡️', '🔐', '⚡', '🔑', '👁️', '🌐', '🔥'];

            function addIcon() {
                const icon = document.createElement('div');
                icon.className = 'security-icon';
                icon.textContent = icons[Math.floor(Math.random() * icons.length)];
                icon.style.left = Math.random() * 100 + '%';
                icon.style.top = Math.random() * 100 + '%';
                icon.style.animationDelay = Math.random() * 6 + 's';

                container.appendChild(icon);

                setTimeout(() => {
                    icon.remove();
                }, 12000);
            }

            for (let i = 0; i < 8; i++) {
                setTimeout(addIcon, i * 1000);
            }

            setInterval(addIcon, 2000);
        }

        // Particles
        function createParticles() {
            const container = document.getElementById('particles');

            function addParticle() {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 8 + 's';

                container.appendChild(particle);

                setTimeout(() => {
                    particle.remove();
                }, 8000);
            }

            setInterval(addParticle, 500);
        }

       
        $(document).ready(function() {
    
            $(".toggle-password").click(function() {
        
                // Toggle the eye icon
        
                $(this).toggleClass("fa-eye fa-eye-slash");
        
       
                // Find the password input (previous sibling)
        
                var input = $(this).siblings('input[type="password"], input[type="text"]');
        
        
                // Toggle password visibility
        
                if (input.attr("type") === "password") {
          
                    input.attr("type", "text");
       
                } else {
            
                    input.attr("type", "password");
       
                }
   
            });

        });


      



   


        // Input Effects
        document.addEventListener('DOMContentLoaded', function() {
            createMatrixRain();
            createSecurityIcons();
            createParticles();

            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('focus', () => input.style.transform = 'scale(1.02)');
                input.addEventListener('blur', () => input.style.transform = 'scale(1)');
            });
        });
    </script>
    <script src="script.js"></script>
</body>
</html>
