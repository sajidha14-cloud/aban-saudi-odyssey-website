<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/ai_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (empty(GEMINI_API_KEY)) {
    http_response_code(500);
    echo json_encode(['error' => 'GEMINI_API_KEY is not set in Render Environment variables.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = trim($input['message'] ?? $_POST['message'] ?? '');

if ($userMessage === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Message cannot be empty.']);
    exit;
}

$payload = [
    'model' => GEMINI_MODEL,
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a helpful Saudi Arabia travel guide for Aban’s Saudi Odyssey. Keep answers friendly, concise, and practical.'
        ],
        [
            'role' => 'user',
            'content' => $userMessage
        ]
    ]
];

$ch = curl_init(GEMINI_API_URL);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GEMINI_API_KEY
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 25
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    http_response_code(502);
    echo json_encode(['error' => 'Connection error: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode >= 400) {
    http_response_code($httpCode);
    echo json_encode([
        'error' => $data['error']['message'] ?? 'Gemini API error',
        'status' => $httpCode
    ]);
    exit;
}

$reply = $data['choices'][0]['message']['content'] ?? 'Sorry, I could not generate a reply.';
echo json_encode(['reply' => $reply]);
