<?php
declare(strict_types=1);

function ensureSessionStarted(): void 
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function setFlash(string $type, string $message): void 
{
    ensureSessionStarted();
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function consumeFlash(): ?array 
{
    ensureSessionStarted();
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}