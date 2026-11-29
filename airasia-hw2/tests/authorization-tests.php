<?php
require_once __DIR__ . '/../includes/authorization.php';

startSecureSession();
$_SESSION = [];

$tests = [
    'Customer role is case-insensitive' => static function (): bool {
        $_SESSION['role'] = 'Customer';
        return hasRole('customer');
    },
    'Customer does not have Admin role' => static function (): bool {
        $_SESSION['role'] = 'Customer';
        return !hasRole('admin');
    },
    'Admin role is case-insensitive' => static function (): bool {
        $_SESSION['role'] = 'Admin';
        return hasRole('admin');
    },
    'Unknown roles are not authorized' => static function (): bool {
        $_SESSION['role'] = 'superuser';
        return !hasRole('admin') && !hasRole('customer');
    },
    'Missing role is not authorized' => static function (): bool {
        unset($_SESSION['role']);
        return !hasRole('admin') && !hasRole('customer');
    },
];

$failures = 0;
foreach ($tests as $name => $test) {
    if ($test()) {
        echo "PASS: {$name}\n";
    } else {
        ++$failures;
        echo "FAIL: {$name}\n";
    }
}

exit($failures === 0 ? 0 : 1);
