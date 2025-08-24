<?php
require 'rsa_helper.php';

$publicKey = get_public_key();
$privateKey = get_private_key();

$original = "MySecret123!";

// Encrypt with Public Key
$encrypted = rsa_encrypt($original, $publicKey);

// Decrypt with Private Key
$decrypted = rsa_decrypt($encrypted, $privateKey);

// Show the results
echo "<h2>RSA Encryption/Decryption Test</h2>";
echo "<strong>Original:</strong> $original<br><br>";
echo "<strong>Encrypted (Base64):</strong><br>$encrypted<br><br>";
echo "<strong>Decrypted:</strong> $decrypted<br><br>";

if ($original === $decrypted) {
    echo "<span style='color:green;'>✅ Success! RSA encryption and decryption work correctly.</span>";
} else {
    echo "<span style='color:red;'>❌ Decryption failed. Please check your key files or functions.</span>";
}
?>
