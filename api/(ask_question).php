<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$name     = trim($input['name'] ?? '');
$email    = trim($input['email'] ?? '');
$question = trim($input['question'] ?? '');

if ($name === '' || $email === '' || $question === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please complete your name, email, and question.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'book_db');
if (!$conn) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Database connection failed.']);
    exit;
}

$status = 'Unanswered';
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO questions_form (name, email, question, status) VALUES (?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to prepare question query.']);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $question, $status);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not submit your question.']);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo json_encode([
    'ok' => true,
    'message' => 'Your question has been sent! We will reply to your email soon.',
]);