<?php
require_once __DIR__ . '/db_connect.php';

header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['send'])) {
    echo 'something went wrong please try again!';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$question = trim($_POST['question'] ?? '');

if ($name === '' || $email === '' || $question === '') {
    echo 'Please fill in your name, email, and question.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Please enter a valid email address.';
    exit;
}

$connection = get_db_connection();
if (!$connection) {
    echo 'Error: Unable to connect to the database.';
    exit;
}

try {
    $stmt = $connection->prepare(
        'INSERT INTO questions_form (name, email, question) VALUES (?, ?, ?)'
    );
    $stmt->bind_param('sss', $name, $email, $question);
    $stmt->execute();
    $stmt->close();
    $connection->close();
} catch (mysqli_sql_exception $e) {
    error_log('(question_form).php insert error: ' . $e->getMessage());
    $connection->close();
    echo 'Error: Could not save your question.';
}
