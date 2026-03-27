<?php
function ai_explain($question, $correct_ans) {
    // 1. Your OpenRouter Key (Keep this the same)
    $apiKey = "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"; 
    
    $url = "https://openrouter.ai/api/v1/chat/completions";

    $prompt = "Explain in 2 short, simple sentences why '$correct_ans' is the correct answer to: '$question'.";

    $data = [
        // FIX: Changed model ID to the official OpenRouter GPT-4o mini string
        "model" => "openai/gpt-4o-mini", 
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: http://localhost', // Required by OpenRouter
        'X-Title: AI Exam System'         // Shows up in your OpenRouter dashboard
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20); // GPT-4o can sometimes take a moment

    $response = curl_exec($ch);
    $result = json_decode($response, true);
    curl_close($ch);

    // The standardized response path
    if (isset($result['choices'][0]['message']['content'])) {
        return trim($result['choices'][0]['message']['content']);
    }

    if (isset($result['error'])) {
        // This will now show you if you ran out of credits ($) on OpenRouter
        return "AI Bridge Error: " . $result['error']['message'];
    }

    return "The AI is currently processing. Please refresh.";
}
?>