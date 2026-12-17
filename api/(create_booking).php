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

require_once __DIR__ . '/../(send_mail).php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$name              = trim($input['name'] ?? '');
$email             = trim($input['email'] ?? '');
$phone             = trim($input['phone'] ?? '');
$address           = trim($input['address'] ?? '');
$location          = trim($input['location'] ?? '');
$guests            = (int)($input['guests'] ?? 1);
$airline           = trim($input['airline'] ?? '');
$departure_airport = trim($input['departure_airport'] ?? '');
$arrivals          = trim($input['arrivals'] ?? '');
$leaving           = trim($input['leaving'] ?? '');

if ($name === '' || $email === '' || $location === '' || $airline === '' || $departure_airport === '' || $arrivals === '' || $leaving === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please fill in all required booking fields, including airline and departure airport.']);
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

$token = bin2hex(random_bytes(16));
$status = 'Pending';

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO book_form (name, email, phone, address, location, guests, airline, departure_airport, arrivals, leaving, status, token)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to prepare booking statement.']);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sssssissssss',
    $name,
    $email,
    $phone,
    $address,
    $location,
    $guests,
    $airline,
    $departure_airport,
    $arrivals,
    $leaving,
    $status,
    $token
);

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save booking.']);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = preg_replace('#/api$#', '', dirname($_SERVER['SCRIPT_NAME']));
$confirmLink = "{$scheme}://{$host}{$baseDir}/(confirm_booking).php?token=" . urlencode($token);

$subject = "Confirm Your Booking - Aban's Saudi Odyssey";
$body = "
    <div style='font-family:Poppins,Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #222;padding:24px;'>
        <h2 style='color:#8e44ad;'>Assalamu Alaikum " . htmlspecialchars($name) . ",</h2>
        <p>Thank you for starting a booking with <strong>Aban’s Saudi Odyssey</strong> for <strong>" . htmlspecialchars($location) . "</strong>.</p>
        <p><strong>Airline:</strong> " . htmlspecialchars($airline) . "<br>
        <strong>Departure Airport:</strong> " . htmlspecialchars($departure_airport) . "<br>
        <strong>Guests:</strong> " . (int)$guests . "<br>
        <strong>Dates:</strong> " . htmlspecialchars($arrivals) . " to " . htmlspecialchars($leaving) . "</p>
        <p>Please confirm your booking by clicking the link below:</p>
        <p><a href='" . htmlspecialchars($confirmLink) . "' style='background:#8e44ad;color:#fff;padding:10px 18px;text-decoration:none;border-radius:4px;'>Confirm My Booking</a></p>
    </div>
";

$mailError = '';
$sent = sendOdysseyEmail($email, $name, $subject, $body, $mailError);

if (!$sent) {
    echo json_encode([
        'ok' => true,
        'warning' => 'Booking saved as Pending, but email failed: ' . $mailError,
    ]);
    exit;
}

echo json_encode([
    'ok' => true,
    'message' => 'Booking received! Check your email to confirm and complete your reservation.',
]);