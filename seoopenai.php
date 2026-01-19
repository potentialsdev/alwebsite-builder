<?php
function callOpenAI($prompt) {
    $apiKey = 'OPENAI_API_KEY';
    $url = 'https://api.openai.com/v1/chat/completions';

    $postData = [
        "model" => "gpt-3.5-turbo",
        "messages" => [
            ["role" => "system", "content" => "You are a helpful SEO assistant."],
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0.7,
        "max_tokens" => 300
    ];

    $headers = [
        "Content-Type: application/json",
        "Authorization: Bearer "
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        return "cURL Error: " . curl_error($ch);
    }

    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($http_status != 200) {
        return "API Error ($http_status): " . ($data['error']['message'] ?? 'Unknown error');
    }

    return $data['choices'][0]['message']['content'] ?? "No response from OpenAI.";
}
?>
