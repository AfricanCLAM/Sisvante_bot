<?php

namespace App\AI;

class AIClient
{
    private $apiKey;
    private $endpoint = "https://ai.sumopod.com/v1/chat/completions";

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey ?? getenv('OPENAI_COMPATIBLE_KEY');
    }

    public function chat($messages)
    {
        $payload = [
            "model" => "seed-2-0-lite-free",
            "messages" => $messages,
            "temperature" => 0.7,
            "max_tokens" => 150
        ];

        $ch = curl_init($this->endpoint);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer " . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            file_put_contents(
                __DIR__ . '/../log/error.log',
                "[" . date("Y-m-d H:i:s") . "] CURL ERROR: " . $error . PHP_EOL,
                FILE_APPEND
            );
        }

        curl_close($ch);

        $data = json_decode($response, true);

        return $data["choices"][0]["message"]["content"] ?? null;
    }
}
