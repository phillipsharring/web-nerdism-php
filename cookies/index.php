<?php
$visits = (int) ($_COOKIE['visits'] ?? 0) + 1;

// Wants a cookie?

setcookie('visits', (string) $visits, [
    'expires' => time() + 3600,
    'httponly' => true,
    'samesite' => 'Lax',
]);

echo "Visit number $visits.\n";
