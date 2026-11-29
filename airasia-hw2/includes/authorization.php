<?php
require_once __DIR__ . '/auth.php';

function currentUserRole(): ?string
{
    startSecureSession();

    $role = $_SESSION['role'] ?? null;
    if (!is_string($role)) {
        return null;
    }

    $role = strtolower(trim($role));
    return in_array($role, ['admin', 'customer'], true) ? $role : null;
}

function hasRole(string ...$roles): bool
{
    $currentRole = currentUserRole();
    if ($currentRole === null) {
        return false;
    }

    foreach ($roles as $role) {
        if (strtolower(trim($role)) === $currentRole) {
            return true;
        }
    }

    return false;
}

function requireRole(string $role, string $loginPath = 'login.php'): void
{
    requireAnyRole([$role], $loginPath);
}

function requireAnyRole(array $roles, string $loginPath = 'login.php'): void
{
    requireLogin($loginPath);

    if (!hasRole(...$roles)) {
        http_response_code(403);
        exit('Forbidden.');
    }
}