<?php

function callOpenAI($prompt, $type = 'text') {
    $apiKey = 'Open_Ai'; 
    $ch = curl_init();

    if ($type === 'text') {
        $data = [
            "model" => "gpt-3.5-turbo",
            "messages" => [["role" => "user", "content" => $prompt]],
            "temperature" => 0.7
        ];
        $url = "https://api.openai.com/v1/chat/completions";
    } elseif ($type === 'image') {
        $data = [
            "prompt" => $prompt,
            "n" => 1,
            "size" => "512x512"
        ];
        $url = "https://api.openai.com/v1/images/generations";
    }

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer "
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($type === 'text') {
        return $result['choices'][0]['message']['content'] ?? 'No response.';
    } elseif ($type === 'image') {
        return $result['data'][0]['url'] ?? '';
    }

    return '';
}
?>
