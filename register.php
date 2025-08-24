<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Secure Registration System</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery added -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  
</head>
<body>
  <div class="cyber-bg">
    <div class="circuit-lines"></div>
    <div class="matrix-rain" id="matrix"></div>
    <div class="security-icons" id="icons"></div>
    <div class="particles" id="particles"></div>
  </div>

  <div class="container">
    <div class="register-box">
      <h2>🛡️ CREATE ACCOUNT</h2>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
      <?php endif; ?>

      <form id="registerForm" action="process_register.php" method="post">
        <div class="form-group input-container">
          <input type="text" name="username" id="username" placeholder="👤 Username " required>
          <div id="usernameValidation" class="validation-message"></div>
        </div>

        <div class="form-group input-container">
          <input type="email" name="email" id="email" placeholder="📧 Email address" required>
          <div id="emailValidation" class="validation-message"></div>
        </div>

        <div class="form-group input-container">
          <input type="password" name="password" id="password" placeholder="🔑 Password (min 8 characters)" required>
          <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>

          <div class="strength-container">
            <div class="strength-bar">
              <div class="strength-fill" id="strengthFill"></div>
            </div>
            <div id="strengthMessage" class="password-strength">Enter password to check strength</div>

            <div class="requirements" id="requirements">
              <div class="requirement" id="req1"><span class="requirement-icon">❌</span> Min 8 characters</div>
              <div class="requirement" id="req2"><span class="requirement-icon">❌</span> Lowercase letter</div>
              <div class="requirement" id="req3"><span class="requirement-icon">❌</span> Uppercase letter</div>
              <div class="requirement" id="req4"><span class="requirement-icon">❌</span> Number</div>
              <div class="requirement" id="req5"><span class="requirement-icon">❌</span> Special character</div>
              <div class="requirement" id="req6"><span class="requirement-icon">❌</span> No common patterns</div>
            </div>
          </div>
        </div>

        <div class="form-group input-container">
          <input type="password" id="confirmPassword" placeholder="🔒 Confirm Password" required>
          <div id="passwordMatch" class="validation-message"></div>
        </div>

        <div class="recaptcha-container">
          <div class="g-recaptcha" data-sitekey="6LclulkrAAAAAGfRk90shYz2K-eafmoWEX2EgzzR" data-callback="captchaCallback"></div>
        </div>

        <button type="submit" id="submitBtn" disabled>🚀 CREATE SECURE ACCOUNT</button>
      </form>

      <div class="auth-switch">
        Already have an account? <a href="index.php">🔐 Sign in</a>
      </div>

      <div class="security-policy">
        <h4>🛡️ Security Policies & Features</h4>
        <ul>
          <li>✅ Passwords encrypted with bcrypt</li>
          <li>✅ Account lockout after 3 failed attempts</li>
          <li>✅ Password rotation enforced</li>
          <li>✅ No password reuse</li>
          <li>✅ reCAPTCHA protection</li>
          <li>✅ Real-time password validation</li>
          <li>✅ Prepared statements</li>
          <li>✅ Secure session handling</li>
        </ul>
      </div>
    </div>
  </div>

  <script src="script.js"></script>
  <script>
    document.getElementById('confirmPassword').addEventListener('input', function () {
  const pass = document.getElementById('password').value;
  const confirm = this.value;
  const message = document.getElementById('passwordMatch');

  if (pass !== confirm) {
    message.textContent = "❌ Passwords do not match!";
    message.style.color = "red";
  } else {
    message.textContent = "✅ Passwords match!";
    message.style.color = "green";
  }
});

  </script>
</body>
</html>
