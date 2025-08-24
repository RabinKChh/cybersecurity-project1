Secure User Registration and Login System

Author: Rabin Kumar Chhatkuli  
Date: 04/07/2025  
Course: CET324 – Advanced CyberSecurity  
Institution: ISMT College

-------------------------------------------------------------------------------
1. Project Overview
-------------------------------------------------------------------------------

This prototype web application, built with PHP and MySQL, demonstrates secure system design principles for user authentication and registration. The system emphasizes both security and usability through the following key features:

- Enforced password strength validation with real-time feedback  
- Google reCAPTCHA v2 integration to prevent automated bot registrations  
- Password hashing using bcrypt for secure credential storage  
- Optional RSA public key encryption for sensitive data  
- Protection against SQL injection using prepared statements  
- Secure session management with automatic session ID regeneration  
- Input sanitization to prevent cross-site scripting (XSS) and injection attacks  
- Email-based password reset with secure, time-limited tokens  
- Account lockout mechanism after repeated failed login attempts  
- Audit logging of critical security events for monitoring and review  

-------------------------------------------------------------------------------
2. Folder Structure
-------------------------------------------------------------------------------

/project-folder  
│  
├── dashboard.php             → User dashboard after successful login  
├── db_connect.php            → Database connection handler  
├── forgot_password.php       → Password reset request page  
├── index.php                 → User login interface  
├── logout.php                → Secure session termination script  
├── process_login.php         → Login form submission processing  
├── process_register.php      → Registration form processing and validation  
├── profile.php               → User profile viewing and editing page  
├── register.php              → User registration form  
├── reset_password.php        → Password reset page via token  
├── rsa_helper.php            → RSA encryption/decryption utilities (optional)  
├── script.js                 → Client-side JavaScript for password validation and UI enhancements  
├── settings.php              → User account settings page  
├── style.css                 → Application styling and responsive design  
├── test_rsa.php              → RSA functionality testing script  
├── users.json                → Optional JSON file for user data or logging  
├── /keys                     → Directory storing cryptographic keys (e.g., public_key.pem)  
└── README.txt                → Project documentation (this file)  

-------------------------------------------------------------------------------
3. Installation Instructions
-------------------------------------------------------------------------------

1. Extract the project files into your local server directory (e.g., 'htdocs' for XAMPP).  
2. Import the provided 'database.sql' into your MySQL server using phpMyAdmin or MySQL CLI.  
3. Enable the PHP `openssl` extension if you plan to use RSA encryption features.  
4. Update Google reCAPTCHA secret and site keys in `register.php` and relevant files with your own keys.  
5. Configure SMTP details in `forgot_password.php` to enable email sending for password resets.  
6. Launch your browser and navigate to:  
   http://localhost/cybersecurity/register.php  

-------------------------------------------------------------------------------
4. Database Details
-------------------------------------------------------------------------------

Database: `cybersecurity`  
Table: `register`

| Field       | Type                 | Description                      |
|-------------|----------------------|--------------------------------|
| id          | INT AUTO_INCREMENT PK| Unique user identifier          |
| username    | VARCHAR(220)         | User’s chosen username          |
| email       | VARCHAR(100)         | User’s email address            |
| password    | VARCHAR(255)         | Hashed password using bcrypt   |
| reset_token | VARCHAR(255), NULL   | Token for password reset        |
| token_expiry| DATETIME, NULL       | Expiration datetime for token   |
| created_at  | TIMESTAMP            | Account creation timestamp      |

-------------------------------------------------------------------------------
5. Security Features Implemented
-------------------------------------------------------------------------------

✔ Secure password hashing with bcrypt  
✔ Enforced strong password policy with real-time UI feedback  
✔ Google reCAPTCHA v2 to block automated registrations  
✔ Optional RSA encryption for sensitive data protection  
✔ Use of prepared statements to prevent SQL injection  
✔ Secure session handling with ID regeneration and timeout  
✔ Input sanitization to prevent XSS and injection attacks  
✔ Password reset via secure, expiring email tokens  
✔ Account lockout after 3 failed login attempts to deter brute-force attacks  
✔ Logging of security-related events for auditing and monitoring  

-------------------------------------------------------------------------------
6. Future Enhancements
-------------------------------------------------------------------------------

- Implement multi-factor authentication (MFA) for additional security layers  
- Add email verification during user registration  
- Automatic session expiration and logout after inactivity  
- Integration of CAPTCHA alternative for better accessibility (e.g., invisible reCAPTCHA)  
- Enhanced audit logging with detailed reports and alerts  
- Support for OAuth and social media logins  
- Implement rate limiting on login and password reset attempts  

-------------------------------------------------------------------------------
7. Credits
-------------------------------------------------------------------------------

- Google reCAPTCHA: https://www.google.com/recaptcha/  
- PHP Official Documentation: https://www.php.net  
- OWASP Secure Coding Practices: https://owasp.org/www-project-secure-coding-practices/  
- NIST Special Publication 800-63B: https://pages.nist.gov/800-63-3/sp800-63b.html  
- OpenSSL Project: https://www.openssl.org/  

-------------------------------------------------------------------------------
End of README.txt
-------------------------------------------------------------------------------
