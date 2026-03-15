<?php

namespace App;

use PDO;

function isAuthorized(string $telegram_id): bool
{
    $pdo = db();

    $stmt = $pdo->prepare("SELECT authorized FROM users WHERE telegram_id=?");
    $stmt->execute([$telegram_id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user && $user["authorized"] == 1;
}

function saveMessage(string $telegram_id, string $role, string $message): void
{
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO conversations (telegram_id, role, message)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([$telegram_id, $role, $message]);
}

function getConversationHistory(string $telegram_id): array
{
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT role, message
        FROM conversations
        WHERE telegram_id=?
        ORDER BY created_at ASC
        LIMIT 35
    ");

    $stmt->execute([$telegram_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dbPath = __DIR__ . '/../database/bot.db';

        $pdo = new PDO("sqlite:" . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    return $pdo;
}

function logError(string $message): void
{
    $logDir = __DIR__ . '/log';
    $logFile = $logDir . '/error.log';

    // ensure log directory exists
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $timestamp = date("Y-m-d H:i:s");

    $entry = "[" . $timestamp . "] " . $message . PHP_EOL;

    file_put_contents($logFile, $entry, FILE_APPEND);
}
