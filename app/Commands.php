<?php

namespace App;

require __DIR__ . '/helper_function.php';

function handleCommand(string $userMessage, string $fullName): string
{
    $replyMsg = "";

    // Check for "/code #code" using regex
    if (preg_match('/^\/code\s+#(\d+)/i', $userMessage, $matches)) {
        $input = $matches[1];
        return parseInput($input);
    }

    // Handle /strlowercase #text command
    if (preg_match('/^\/strlowercase\s+#(.+)/i', $userMessage, $matches)) {
        $input = $matches[1];
        return strlowercase($input);
    }

    // Match basic commands
    switch ($userMessage) {
        case "/start":
            $replyMsg = "Konnichiwa, $fullName! 👋 Welcome to [name] BOT! 
                \n /code #code: Test Bot Input recognizition
                \n /strlowercase #text: Convert text to lowercase
                \n /ping: Ping the bot
                \n /list: Get list of the bot command";
            break;

        case "/ping":
            $replyMsg = "Pong! 🏓 The bot is functioning normally.";
            break;

        case "/list":
            $replyMsg = "
                \n /code #code: Test Bot Input recognizition
                \n /strlowercase #text: Convert text to lowercase
                \n /ping: Ping the bot
                \n /list: Get list of the bot command";
            break;

        default:
            $replyMsg = "I don't recognize that command. Type /list for available commands.";
            break;
    }

    return $replyMsg;
}

function parseInput(string $input): string
{
    return "You submitted code : " + $input;
}
