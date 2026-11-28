<?php
// /api/order.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
$config = require __DIR__ . '/../config.php';

function fail($m) { exit(json_encode(['success' => false, 'error' => $m], JSON_UNESCAPED_UNICODE)); }
function clean($v, $max, $multi = false) {
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string)$v);
    if (!$multi) $v = preg_replace('/\s+/u', ' ', $v);
    return mb_substr(trim($v), 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); fail('Method not allowed'); }
$ip = $_SERVER['REMOTE_ADDR'];

if (!empty($_POST['website'])) { // ловушка для ботов
    exit(json_encode(['success' => true, 'order_id' => 0, 'total_price' => 0, 'vk_text' => '']));
}
if (!check_rate_limit($pdo, $ip, 'order', 5, 60)) {
    fail('Слишком много заявок с вашего адреса. Напишите нам в VK или MAX.');
}

$name     = clean($_POST['name'] ?? '', 100);
$phone    = clean($_POST['phone'] ?? '', 30);
$type     = clean($_POST['type'] ?? '', 20);
$weight   = clean($_POST['weight'] ?? '', 50);
$filling  = clean($_POST['filling'] ?? '', 150);
$decor    = clean($_POST['decor'] ?? '', 100);
$date     = clean($_POST['date'] ?? '', 10);
$delivery = clean($_POST['delivery'] ?? '', 20);
$comment  = clean($_POST['comment'] ?? '', 1000, true);
$urgent   = !empty($_POST['urgent']) ? 1 : 0;

if ($name === '' || $filling === '') fail('Заполните имя и выберите начинку.');
$digits = preg_replace('/\D/', '', $phone);
if (strlen($digits) < 10 || strlen($digits) > 12) fail('Проверьте номер телефона.');
if (!in_array($type, ['bento', 'small', 'large', 'other'], true)) fail('Выберите тип торта.');
if (!in_array($delivery, ['pickup', 'delivery'], true)) fail('Выберите способ получения.');

$d = DateTime::createFromFormat('!Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) fail('Выберите дату.');
if ($d < new DateTime('today')) fail('Эта дата уже прошла.');
if ($d->format('N') === '1') fail('Понедельник выходной, выберите другую дату.');
$st = $pdo->prepare("SELECT COUNT(*) FROM busy_dates WHERE date = ?");
$st->execute([$date]);
if ($st->fetchColumn() > 0) fail('Эта дата занята, выберите другую.');

// цена считается только на сервере
$s = [];
foreach ($pdo->query("SELECT key_name, value FROM settings") as $r) $s[$r['key_name']] = (int)$r['value'];
$kg = (float)str_replace(',', '.', $weight);
$price = 0;
if ($type === 'bento')      $price = $decor === 'print' ? ($s['bento_print'] ?? 0) : ($s['bento_text'] ?? 0);
elseif ($type === 'small')  $price = $s['cake_small'] ?? 0;
elseif ($type === 'large')  $price = (int)round(max($kg, 1.5) * ($s['cake_kg'] ?? 0));
if ($decor === 'figures') $price += $s['decor_figures_price'] ?? 0;
if ($decor === 'print' && $type !== 'bento') $price += $s['decor_print_price'] ?? 0;
if ($urgent) $price += $s['urgent_fee'] ?? 0;
if ($delivery === 'delivery' && !($type === 'large' && $kg >= ($s['delivery_free_from_kg'] ?? 5))) {
    $price += $s['delivery_price'] ?? 0;
}

add_rate_limit($pdo, $ip, 'order');
$st = $pdo->prepare("INSERT INTO orders (client_name, client_phone, cake_type, weight, filling, decor, date, is_urgent, delivery, comment, total_price, status) VALUES (?,?,?,?,?,?,?,?,?,?,?, 'новая')");
$st->execute([$name, $phone, $type, $weight, $filling, $decor, $date, $urgent, $delivery, $comment, $price]);
$id = $pdo->lastInsertId();

$host = preg_replace('/^www\./', '', $_SERVER['SERVER_NAME'] ?? 'localhost');
$subject = mb_encode_mimeheader("Новый заказ #{$id} с сайта", 'UTF-8');
$body = "Новый заказ #{$id}\nИмя: {$name}\nТелефон: {$phone}\nТип: {$type}\nВес: {$weight}\nНачинка: {$filling}\nДекор: {$decor}\nДата: {$date}" . ($urgent ? ' (срочно)' : '') . "\nПолучение: {$delivery}\nКомментарий: {$comment}\nПримерная сумма: {$price} ₽\n";
$headers = "From: noreply@{$host}\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if (!empty($config['admin_email'])) @mail($config['admin_email'], $subject, $body, $headers);

echo json_encode([
    'success' => true,
    'order_id' => $id,
    'total_price' => $price,
    'vk_text' => "Здравствуйте! Хочу заказать торт.\nЗаявка #{$id}\nИмя: {$name}\nТелефон: {$phone}\nТип: {$type}\nВес: {$weight}\nНачинка: {$filling}\nДекор: {$decor}\nДата: {$date}\nПолучение: {$delivery}\nКомментарий: {$comment}\nПримерная сумма: {$price} ₽",
], JSON_UNESCAPED_UNICODE);