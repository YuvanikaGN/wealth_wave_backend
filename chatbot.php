<?php
// Your Gemini API key
$api_key = "AIzaSyDE_I-wdeByHlDmksCFz5tGp5owZzIkPxw";

// Model you want to use
$model = "gemma-3-4b-it";

// Endpoint
$endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$api_key}";

// Example message from user
$input = json_decode(file_get_contents("php://input"), true);
$message = $input['message'] ?? '';

// Prepare data with instruction + user message
$data = [
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                [
                    "text" => "You are a chatbot. Reply in short, casual sentences (max 2 lines). 
                               Answer directly to the prompt, not generic. 
                               Keep it natural like chatting with a friend."
                ]
            ]
        ],
        [
            "role" => "user",
            "parts" => [
                ["text" => $message]
            ]
        ]
    ]
];

// Initialize cURL
$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Execute request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Return response
if ($httpCode === 200) {
    $responseData = json_decode($response, true);

    // Extract only reply text
    $replyText = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? "No reply";

    // Clean unwanted characters
    $replyText = strip_tags($replyText);              
    $replyText = preg_replace('/[*_#`>-]/', '', $replyText); 
    $replyText = preg_replace('/\s+/', ' ', $replyText);     
    $replyText = trim($replyText);

    // Enforce max 2 sentences / ~200 chars
    $sentences = preg_split('/(?<=[.!?])\s+/', $replyText);
    if (count($sentences) > 2) {
        $replyText = $sentences[0] . " " . $sentences[1];
    }
    if (strlen($replyText) > 200) {
        $replyText = substr($replyText, 0, 197) . "...";
    }

    echo json_encode([
        "success" => true,
        "reply" => $replyText
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Failed to get response. HTTP Code: $httpCode",
        "response" => $response
    ]);
}
?>
