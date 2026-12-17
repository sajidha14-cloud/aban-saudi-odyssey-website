<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: about.php');
    exit;
}

$connection = mysqli_connect('localhost', 'root', '', 'book_db');
if (!$connection) {
    die('Connection failed: ' . mysqli_connect_error());
}

$userName   = trim($_POST['user_name'] ?? '');
$rating     = (int)($_POST['rating'] ?? 5);
$reviewText = trim($_POST['review_text'] ?? '');
$cameraData = trim($_POST['camera_data'] ?? '');

if ($userName === '' || $reviewText === '') {
    header('Location: about.php?review_error=missing_fields#addReviewSection');
    exit;
}

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

$uploadDir = __DIR__ . '/images/reviews';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$avatarDbPath = 'images/default_avatar.png';

if (!empty($_FILES['photo_file']['name']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
    $tmpPath = $_FILES['photo_file']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (in_array($ext, $allowedExts, true)) {
        $fileName = 'rev_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $uploadDir . '/' . $fileName;
        if (move_uploaded_file($tmpPath, $destPath)) {
            $avatarDbPath = 'images/reviews/' . $fileName;
        }
    }
} elseif ($cameraData !== '' && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/', $cameraData, $matches)) {
    $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
    $decoded = base64_decode($matches[2], true);
    if ($decoded !== false && strlen($decoded) <= 5 * 1024 * 1024) {
        $fileName = 'cam_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $uploadDir . '/' . $fileName;
        if (file_put_contents($destPath, $decoded) !== false) {
            $avatarDbPath = 'images/reviews/' . $fileName;
        }
    }
}

$safeName   = mysqli_real_escape_string($connection, $userName);
$safeReview = mysqli_real_escape_string($connection, $reviewText);
$safeAvatar = mysqli_real_escape_string($connection, $avatarDbPath);

$sql = "INSERT INTO reviews (user_name, rating, review_text, avatar_path)
        VALUES ('$safeName', $rating, '$safeReview', '$safeAvatar')";

if (mysqli_query($connection, $sql)) {
    header('Location: about.php?review_submitted=1#reviewsSection');
} else {
    header('Location: about.php?review_error=db_error#addReviewSection');
}
exit;