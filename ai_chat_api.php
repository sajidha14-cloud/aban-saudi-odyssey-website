<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=UTF-8');
require_once 'ai_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$rawInput = file_get_contents('php://input');
$payload = json_decode($rawInput, true);
$userMessage = trim($payload['message'] ?? '');
$history = is_array($payload['history'] ?? null) ? $payload['history'] : [];

if ($userMessage === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a message before sending.']);
    exit;
}

if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '' || GEMINI_API_KEY === 'YOUR_GOOGLE_AI_STUDIO_API_KEY') {
    http_response_code(500);
    echo json_encode(['error' => 'Please set a valid GEMINI_API_KEY in ai_config.php.']);
    exit;
}

$primaryModel = defined('GEMINI_MODEL') && GEMINI_MODEL !== '' ? GEMINI_MODEL : 'gemini-4-hydrogen';
$fallbackModel = 'gemini-3.5-flash-lite';

$systemPrompt = <<<PROMPT
You are the friendly AI Saudi Travel Concierge for "Aban’s Saudi Odyssey - Travel and Tourism".
Help visitors plan trips across the Kingdom of Saudi Arabia, choose packages, compare airlines, and pick departure airports.

Official Packages & Per-Guest Prices on our website:
- Qiddiya City: $121.00
- Red Sea: $36.00
- Mecca & Medina: $124.00
- Al Ula: $36.00
- Diriyah: $36.00
- Riyadh: $36.00
- Al Ahsa: $36.00
- King Abdullah Economic City & Jeddah: $900.00
- Riyadh (Arabian Desert): $36.00
- Medina: $36.00
- Abha: $16.00
- Taif: $16.00

Partner Airlines & Departure Airports available on book.php:
- Saudia: King Abdulaziz, King Khalid, Dubai, Cairo, London Heathrow, John F. Kennedy
- Riyadh Air: Chhatrapati Shivaji Maharaj, Dubai, London Heathrow, Ninoy Aquino, Soekarno-Hatta, Islamabad, Allama Iqbal, King Abdulaziz, Cairo, Hazrat Shahjalal, Suvarnabhumi, Adolfo Suárez Madrid–Barajas, Kuala Lumpur
- flynas: Dubai, Cairo, Istanbul, Addis Ababa Bole, King Khalid, King Fahd, King Abdulaziz, Prince Mohammed bin Abdulaziz
- flyadeal: Cairo, King Fahd, Damascus, King Abdulaziz, Istanbul, Abha, Prince Mohammed bin Abdulaziz, King Khalid

Writing & Formatting Rules:
- Always use clear grammar, proper capitalization, and complete punctuation.
- End every sentence and every bullet point with a period (unless it ends with a question mark or exclamation mark).
- When listing options or comparisons, use clean bullet points starting with "- " and put a blank line before and after the bullet list.
- Keep responses concise, warm, and easy to read (2 to 5 short sentences or bullet points).
- Mention matching packages, prices, airlines, or departure airports from our website when relevant, and invite visitors to click "Book" to reserve.
- Contact info if asked: +966 121-141-9121 | abanssaudiodyssey@gmail.com | An Nasim Al Gharbi, Riyadh.
PROMPT;

$contents = [];
foreach (array_slice($history, -8) as $turn) {
    $role = ($turn['role'] ?? '') === 'model' ? 'model' : 'user';
    $text = trim($turn['text'] ?? '');
    if ($text !== '') {
        $contents[] = [
            'role' => $role,
            'parts' => [['text' => $text]]
        ];
    }
}
$contents[] = [
    'role' => 'user',
    'parts' => [['text' => $userMessage]]
];

$requestBody = [
    'system_instruction' => [
        'parts' => [['text' => $systemPrompt]]
    ],
    'contents' => $contents,
    'generationConfig' => [
        'temperature' => 0.6,
        'maxOutputTokens' => 500
    ]
];

$jsonPayload = json_encode($requestBody);

function callGeminiEndpoint(string $modelName, string $jsonPayload): array
{
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($modelName) . ':generateContent';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . GEMINI_API_KEY
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_TIMEOUT => 25
        ]);
        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'httpCode' => 502, 'error' => 'cURL error: ' . $curlErr];
        }
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nx-goog-api-key: " . GEMINI_API_KEY . "\r\n",
                'content' => $jsonPayload,
                'timeout' => 25,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);
        $response = file_get_contents($url, false, $context);
        if ($response === false) {
            $err = error_get_last();
            return ['ok' => false, 'httpCode' => 502, 'error' => 'Stream failed: ' . ($err['message'] ?? 'unknown error')];
        }
        $httpCode = 200;
        if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $httpCode = (int)$m[1];
        }
    }

    $data = json_decode($response, true);
    if ($httpCode >= 400) {
        $apiMessage = $data['error']['message'] ?? ('Gemini API error (HTTP ' . $httpCode . ').');
        return ['ok' => false, 'httpCode' => $httpCode, 'error' => $apiMessage];
    }

    $reply = trim($data['candidates'][0]['content']['parts'][0]['text'] ?? '');
    if ($reply === '') {
        return ['ok' => false, 'httpCode' => 502, 'error' => 'Sorry, I could not generate a response right now.'];
    }

    return ['ok' => true, 'httpCode' => $httpCode, 'reply' => $reply];
}

function polishBotText(string $text): string
{
    $text = str_replace(["\r\n", "\r"], "\n", $text);

    $lines = explode("\n", $text);
    foreach ($lines as &$line) {
        $trimmed = ltrim($line);
        if (preg_match('/^(\*|-|•)\s+(.+)$/u', $trimmed, $matches)) {
            $item = trim($matches[2]);
            if (!preg_match('/[.!?]["\')\]]*$/u', $item)) {
                $item .= '.';
            }
            $line = '- ' . $item;
        } elseif ($trimmed !== '' && !preg_match('/^#+\s/u', $trimmed)) {
            if (!preg_match('/[.!?]["\')\]]*$/u', $trimmed)) {
                $line = rtrim($line) . '.';
            }
        }
    }
    unset($line);

    return trim(implode("\n", $lines));
}

$result = callGeminiEndpoint($primaryModel, $jsonPayload);

if (!$result['ok'] && in_array($result['httpCode'], [429, 503], true)) {
    usleep(800000); // 0.8 seconds
    $result = callGeminiEndpoint($primaryModel, $jsonPayload);

    if (!$result['ok'] && in_array($result['httpCode'], [429, 503], true) && $fallbackModel !== $primaryModel) {
        $result = callGeminiEndpoint($fallbackModel, $jsonPayload);
    }
}

if (!$result['ok']) {
    http_response_code($result['httpCode'] >= 400 ? $result['httpCode'] : 502);
    echo json_encode(['error' => polishBotText($result['error'])]);
    exit;
}

echo json_encode(['reply' => polishBotText($result['reply'])]);