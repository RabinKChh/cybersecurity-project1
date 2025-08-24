// ========== Animation Functions ==========

// Matrix Rain Effect
function createMatrixRain() {
    const matrix = document.getElementById('matrix');
    const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';

    setInterval(() => {
        const char = document.createElement('div');
        char.className = 'matrix-char';
        char.textContent = chars[Math.floor(Math.random() * chars.length)];
        char.style.left = Math.random() * 100 + '%';
        char.style.animationDuration = (Math.random() * 3 + 2) + 's';
        char.style.fontSize = (Math.random() * 10 + 8) + 'px';
        char.style.opacity = Math.random() * 0.8 + 0.2;
        matrix.appendChild(char);

        setTimeout(() => {
            if (char.parentNode) char.remove();
        }, 5000);
    }, 100);
}

// Security Icons Animation
function createSecurityIcons() {
    const container = document.getElementById('icons');
    const icons = ['🔒', '🛡️', '🔑', '⚡', '🔐', '🚀', '💎', '⭐'];

    setInterval(() => {
        const icon = document.createElement('div');
        icon.className = 'security-icon';
        icon.textContent = icons[Math.floor(Math.random() * icons.length)];
        icon.style.left = Math.random() * 100 + '%';
        icon.style.animationDuration = (Math.random() * 10 + 15) + 's';
        icon.style.fontSize = (Math.random() * 15 + 16) + 'px';
        container.appendChild(icon);

        setTimeout(() => {
            if (icon.parentNode) icon.remove();
        }, 20000);
    }, 3000);
}

// Floating Particles
function createParticles() {
    const container = document.getElementById('particles');

    setInterval(() => {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDuration = (Math.random() * 8 + 10) + 's';
        particle.style.animationDelay = Math.random() * 2 + 's';
        container.appendChild(particle);

        setTimeout(() => {
            if (particle.parentNode) particle.remove();
        }, 20000);
    }, 500);
}

// ========== Password Validation ==========

// Password Strength Checker
function checkPasswordStrength(password) {
    const requirements = [
        { id: 'req1', test: password.length >= 8, text: 'Min 8 characters' },
        { id: 'req2', test: /[a-z]/.test(password), text: 'Lowercase letter' },
        { id: 'req3', test: /[A-Z]/.test(password), text: 'Uppercase letter' },
        { id: 'req4', test: /\d/.test(password), text: 'Number' },
        { id: 'req5', test: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>?]/.test(password), text: 'Special character' },
        { id: 'req6', test: !/(.)\1{2,}|123|abc|password|qwerty/i.test(password), text: 'No common patterns' }
    ];

    let score = 0;
    requirements.forEach(req => {
        const element = document.getElementById(req.id);
        const icon = element.querySelector('.requirement-icon');

        if (req.test) {
            element.classList.add('met');
            icon.textContent = '✅';
            score++;
        } else {
            element.classList.remove('met');
            icon.textContent = '❌';
        }
    });

    const strengthFill = document.getElementById('strengthFill');
    const strengthMessage = document.getElementById('strengthMessage');
    const percentage = (score / requirements.length) * 100;

    strengthFill.style.width = percentage + '%';

    if (score < 2) {
        strengthMessage.textContent = 'Very Weak';
        strengthMessage.style.color = '#ff0080';
    } else if (score < 4) {
        strengthMessage.textContent = 'Weak';
        strengthMessage.style.color = '#ff8c00';
    } else if (score < 5) {
        strengthMessage.textContent = 'Good';
        strengthMessage.style.color = '#ffff00';
    } else if (score < 6) {
        strengthMessage.textContent = 'Strong';
        strengthMessage.style.color = '#00ff41';
    } else {
        strengthMessage.textContent = 'Very Strong';
        strengthMessage.style.color = '#00c6ff';
    }

    return score;
}

// Username Validation
function validateUsername(username) {
    const usernameValidation = document.getElementById('usernameValidation');

    if (username.length >= 3) {
        usernameValidation.textContent = '✅ Username looks good';
        usernameValidation.className = 'validation-message valid';
        return true;
    } else if (username.length > 0) {
        usernameValidation.textContent = '❌ Username must be at least 3 characters';
        usernameValidation.className = 'validation-message invalid';
        return false;
    } else {
        usernameValidation.textContent = '';
        return false;
    }
}


// Confirm Password Match
function validatePasswordMatch(password, confirmPassword) {
    const passwordMatch = document.getElementById('passwordMatch');

    if (confirmPassword && password) {
        if (password === confirmPassword) {
            passwordMatch.textContent = '✅ Passwords match';
            passwordMatch.className = 'validation-message valid';
            return true;
        } else {
            passwordMatch.textContent = '❌ Passwords do not match';
            passwordMatch.className = 'validation-message invalid';
            return false;
        }
    } else {
        passwordMatch.textContent = '';
        return false;
    }
}

// Enable/Disable Submit Button Based on Validations
function validateForm() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const submitBtn = document.getElementById('submitBtn');

    const isUsernameValid = validateUsername(username);
    const isPasswordStrong = checkPasswordStrength(password) >= 5;
    const isPasswordConfirmed = validatePasswordMatch(password, confirmPassword);
    const isCaptchaChecked = window.captchaVerified || false;

    submitBtn.disabled = !(isUsernameValid && isPasswordStrong && isPasswordConfirmed && isCaptchaChecked);
}

// reCAPTCHA callback
function captchaCallback() {
    window.captchaVerified = true;
    validateForm();
}

// ========== Event Listeners ==========

document.addEventListener('DOMContentLoaded', () => {
    createMatrixRain();
    createSecurityIcons();
    createParticles();

    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    usernameInput.addEventListener('input', validateForm);
    passwordInput.addEventListener('input', validateForm);
    confirmPasswordInput.addEventListener('input', validateForm);
});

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

$(".toggle-password").click(function() {
  // Toggle the eye icon class for visual feedback
  $(this).toggleClass("fa-eye fa-eye-slash");
  
  // Get the input field selector from the 'toggle' attribute
  var inputSelector = $(this).attr("toggle");
  var input = $(inputSelector);
  
  // Toggle the input type between password and text
  if (input.attr("type") === "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});

