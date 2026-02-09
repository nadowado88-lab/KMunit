<?php
// Test OpenSSL availability
if (extension_loaded('openssl')) {
    echo "✓ OpenSSL Extension Loaded<br>";
    echo "OpenSSL Version: " . OPENSSL_VERSION_TEXT . "<br>";
    echo "Cipher IV Length Test: " . openssl_cipher_iv_length('aes-256-cbc') . "<br>";
} else {
    echo "✗ OpenSSL Extension NOT Loaded<br>";
    echo "Loaded Extensions: <br>";
    foreach (get_loaded_extensions() as $ext) {
        echo "  - " . $ext . "<br>";
    }
}
?>
