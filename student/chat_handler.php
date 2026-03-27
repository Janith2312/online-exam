<?php
// Force errors to be hidden from the output so they don't break the JSON
error_reporting(0); 
header('Content-Type: application/json');
session_start();

$user_message = $_POST['message'] ?? '';
$apiKey = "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"; 

if (empty($user_message)) {
    echo json_encode(['status' => 'error', 'message' => 'No message received']);
    exit;
}

$data = [
    "model" => "openai/gpt-4o-mini",
    "messages" => [
        ["role" => "system", "content" => "You are an AI Tutor for Woxsen University students."],
        ["role" => "user", "content" => $user_message]
    ]
];

$ch = curl_init("https://openrouter.ai/api/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey,
    'HTTP-Referer: http://localhost'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$result = json_decode($response, true);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200 && isset($result['choices'][0]['message']['content'])) {
    echo json_encode([
        'status' => 'success', 
        'reply' => $result['choices'][0]['message']['content']
    ]);
} else {
    // This part sends the REAL error to your chatbot instead of just saying "Offline"
    $errMsg = $result['error']['message'] ?? 'API Connection Failed';
    echo json_encode([
        'status' => 'error', 
        'message' => "HTTP $http_code: $errMsg"
    ]);
}