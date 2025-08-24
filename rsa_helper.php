<?php
function get_public_key() {
    $publicKey = file_get_contents(__DIR__ . '/keys/public_key.pem');
    return openssl_pkey_get_public($publicKey);
}

function get_private_key() {
    $privateKey = file_get_contents(__DIR__ . '/keys/private_key.pem');
    return openssl_pkey_get_private($privateKey);
}

function rsa_encrypt($plaintext, $pubKeyResource) {
    openssl_public_encrypt($plaintext, $encrypted, $pubKeyResource);
    return base64_encode($encrypted);
}

function rsa_decrypt($encryptedBase64, $privKeyResource) {
    $encrypted = base64_decode($encryptedBase64);
    openssl_private_decrypt($encrypted, $decrypted, $privKeyResource);
    return $decrypted;
}
?>
