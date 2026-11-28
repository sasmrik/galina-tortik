<?php
// /api/review.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/images.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['success' => false, 'error' => 'Method not allowed'], JSON_UNESCAPED_UNICODE));
}

$ip = $_SERVER['REMOTE_ADDR'];
if (!check_rate_limit($pdo, $ip, 'review', 3, 60)) {
    exit(json_encode(['success' => false, 'error' => 'Слишком много отзывов с вашего IP. Попробуйте позже.'], JSON_UNESCAPED_UNICODE));
}

if (!empty($_POST['website'])) {
    exit(json_encode(['success' => true, 'message' => 'Отзыв отправлен'], JSON_UNESCAPED_UNICODE));
}

$name = mb_substr(trim($_POST['name'] ?? ''), 0, 100);
$rating = (int)($_POST['rating'] ?? 5);
$text = mb_substr(trim($_POST['text'] ?? ''), 0, 2000);

if (empty($name) || empty($text) || mb_strlen($text) < 5) {
    exit(json_encode(['success' => false, 'error' => 'Заполните имя и текст отзыва (не менее 5 символов)'], JSON_UNESCAPED_UNICODE));
}

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}

$photo_path = null;
try {
    if (!empty($_FILES['photo']['name'])) {
        $photo_path = save_uploaded_image($_FILES['photo'], 5 * 1024 * 1024, 900);
    }
} catch (RuntimeException $e) {
    exit(json_encode(['success' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE));
}

add_rate_limit($pdo, $ip, 'review');

$stmt = $pdo->prepare("INSERT INTO reviews (name, rating, text, photo, is_approved) VALUES (?, ?, ?, ?, 0)");
$stmt->execute([$name, $rating, $text, $photo_path]);

echo json_encode([
    'success' => true,
    'message' => 'Спасибо за отзыв! Он появится на сайте после проверки кондитером.'
], JSON_UNESCAPED_UNICODE);

