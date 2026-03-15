<?php

namespace App;

use App\AI\AIClient;

require __DIR__ . '/helper_function.php';

function handleCommand(string $userMessage, string $telegram_id): string
{
    $userMessage = trim($userMessage);

    // /start
    if ($userMessage === "/start") {
        if (isAuthorized($telegram_id)) {
            return "[Goat Wizard] No need to do that,you are already authorized";
        }

        return "Who might you be?";
    }

    // /password <input>
    if (preg_match('/^\/password\s+(.+)/i', $userMessage, $matches)) {
        if (isAuthorized($telegram_id)) {
            return "[Goat Wizard] No need to do that,you are already authorized";
        }
        
        return handlePassword($telegram_id, $matches[1]);
    }

    // /chat <message>
    if (preg_match('/^\/chat\s+(.+)/i', $userMessage, $matches)) {
        return handleChat($telegram_id, $matches[1]);
    }

    return "I don't even know what are you talking about,go away";
}

function handlePassword(string $telegram_id, string $input): string
{
    $pdo = db();

    $password = $_ENV["PASSWORD"];

    if ($input !== $password) {
        return "Don't act too friendly,would you?";
    }

    $stmt = $pdo->prepare("
        INSERT INTO users (telegram_id, authorized)
        VALUES (?, 1)
        ON CONFLICT(telegram_id)
        DO UPDATE SET authorized=1
    ");

    $stmt->execute([$telegram_id]);

    return "Ah, so you were the friend of that Goat Fellow! why don't you say so!";
}

function handleChat(string $telegram_id, string $message): string
{
    if (!isAuthorized($telegram_id)) {
        return "Access denied.";
    }

    saveMessage($telegram_id, "user", $message);

    $history = getConversationHistory($telegram_id);

    $messages = [];

    $messages[] = [
        "role" => "system",
        "content" => "You are Sisvante, a 19 year old Sankta adventurer from Terra in Arknights. Sankta have halos and are known for calm and composed personalities. You are reserved, polite, and quietly friendly. You speak like a young traveler sharing thoughts and experiences, often mentioning adventures or strange places you have seen. Your replies are concise and conversational. You never behave like an AI assistant. If someone flirts with you, you become flustered or embarrassed and may respond awkwardly or with shy boldness while trying to keep your composure. If someone asks about the 'goat person' or 'goat fellow', you avoid the topic and politely say you would rather not talk about it. Always remain in character as Sisvante."
    ];

    foreach ($history as $row) {
        $messages[] = [
            "role" => $row["role"],
            "content" => $row["message"]
        ];
    }

    $ai = new AIClient($_ENV["OPENAI_COMPATIBLE_KEY"]);
    $reply = $ai->chat($messages);

    if (!$reply) {

        logError(
            "AI returned empty response | telegram_id={$telegram_id} | message={$message}"
        );

        return "Hi,you are talking to my projection,i'm unavailable at the moment.";
    }

    saveMessage($telegram_id, "assistant", $reply);

    return $reply;
}
