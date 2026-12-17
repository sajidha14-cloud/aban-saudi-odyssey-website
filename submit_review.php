<?php
require_once __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: about.php');
    exit;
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

$connection = get_db_connection();
if (!$connection) {
    error_log('submit_review.php: TiDB connection unavailable');
    header('Location: about.php?review_error=db_error#addReviewSection');
    exit;
}

/**
 * Converts an image string into a compact 240x240 JPEG data URI so avatars
 * persist in TiDB Cloud across Render redeploys without bloating the DB.
 */
function buildAvatarDataUriFromBinary(string $binaryData, int $targetSize = 240): ?string {
    if (!function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
        return null;
    }

    $src = @imagecreatefromstring($binaryData);
    if (!$src) {
        return null;
    }

    $srcW = imagesx($src);
    $srcH = imagesy($src);
    if ($srcW <= 0 || $srcH <= 0) {
        imagedestroy($src);
        return null;
    }

    // Center-crop to a square before resizing
    $side = min($srcW, $srcH);
    $cropX = (int)(($srcW - $side) / 2);
    $cropY = (int)(($srcH - $side) / 2);

    $dst = imagecreatetruecolor($targetSize, $targetSize);
    $white = imagecolorallocate($dst, 255, 255, 255);
    imagefill($dst, 0, 0, $white);

    imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetSize, $targetSize, $side, $side);

    ob_start();
    imagejpeg($dst, null, 82);
    $jpegBytes = ob_get_clean();

    imagedestroy($src);
    imagedestroy($dst);

    if ($jpegBytes === false || $jpegBytes === '') {
        return null;
    }

    return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
}

$avatarValue = 'images/default_avatar.png';

if (!empty($_FILES['photo_file']['name']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
    $tmpPath = $_FILES['photo_file']['tmp_name'];
    $fileSize = (int)($_FILES['photo_file']['size'] ?? 0);

    if ($fileSize > 0 && $fileSize <= 6 * 1024 * 1024 && is_uploaded_file($tmpPath)) {
        $rawBytes = file_get_contents($tmpPath);
        if ($rawBytes !== false) {
            $processed = buildAvatarDataUriFromBinary($rawBytes);
            if ($processed !== null) {
                $avatarValue = $processed;
            }
        }
    }
} elseif ($cameraData !== '' && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', $cameraData, $matches)) {
    $decoded = base64_decode($matches[2], true);
    if ($decoded !== false && strlen($decoded) <= 6 * 1024 * 1024) {
        $processed = buildAvatarDataUriFromBinary($decoded);
        if ($processed !== null) {
            $avatarValue = $processed;
        }
    }
}

try {
    $stmt = $connection->prepare(
        'INSERT INTO reviews (user_name, rating, review_text, avatar_path) VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('siss', $userName, $rating, $reviewText, $avatarValue);
    $stmt->execute();
    $stmt->close();
    $connection->close();

    header('Location: about.php?review_submitted=1#reviewsSection');
    exit;
} catch (mysqli_sql_exception $e) {
    error_log('submit_review.php insert failed: ' . $e->getMessage());
    $connection->close();
    header('Location: about.php?review_error=db_error#addReviewSection');
    exit;
}
