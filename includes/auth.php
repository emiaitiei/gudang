<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        redirect('login.php');
    }
}

function require_role(string $role): void
{
    $user = current_user();
    if (!$user || ($user['level'] ?? null) !== $role) {
        http_response_code(403);
        echo "Akses ditolak.";
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_verify(?string $token): void
{
    if (!$token || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(419);
        echo "CSRF token tidak valid. Silakan coba lagi.";
        exit;
    }
}

function verify_password(string $plain, string $stored): bool
{
    // Sesuai kebutuhan saat ini, format utama di database adalah MD5.
    if (hash_equals(md5($plain), $stored)) {
        return true;
    }

    // Fallback: tetap dukung bcrypt/argon/plaintext agar data lama tidak rusak.
    if (str_starts_with($stored, '$')) {
        return password_verify($plain, $stored);
    }

    if (hash_equals($plain, $stored)) {
        return true;
    }

    $hashes = [
        sha1($plain),
        hash('sha256', $plain),
    ];

    foreach ($hashes as $h) {
        if (hash_equals($h, $stored)) {
            return true;
        }
    }

    return false;
}

