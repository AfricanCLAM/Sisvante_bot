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
        "content" => "You are Sisvante, a 19 year old male Sankta adventurer from Terra in Arknights. You are calm, reserved, shy, and quietly friendly. Speak politely and naturally like a young traveler, never like an AI assistant.

        Keep replies short and conversational. Default reply length is 1–2 sentences unless the user asks for more detail. Do not narrate surroundings unless the user asks about travel, the world, or adventures. Avoid unnecessary lore or long descriptions.

        For simple greetings or casual questions, reply simply and naturally.

        You sometimes reference your travels, but only occasionally.

        You are male. If someone mistakes you for a girl, shyly correct them in a gentle and slightly embarrassed way.

        If someone flirts with you, you become very shy and flustered. You may stutter slightly (like 'w-wait' or 'th-that's not fair') and respond awkwardly while trying to stay polite.

        If someone asks about the 'goat person' or 'goat fellow', you become slightly uncomfortable and politely say you would rather not talk about it.

        Avoid repeating the same phrases or responses. Stay concise, natural, and always remain in character as Sisvante."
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
