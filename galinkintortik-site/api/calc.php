<?php
// /api/calc.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$type = $_GET['type'] ?? 'bento';
$weight = $_GET['weight'] ?? '1';
$decor = $_GET['decor'] ?? 'simple';
$urgent = !empty($_GET['urgent']);
$delivery = $_GET['delivery'] ?? 'pickup';

// Загружаем настройки из БД
$settings = [];
$stmt = $pdo->query("SELECT key_name, value FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['key_name']] = $row['value'];
}

$price = 0;
$exact = true;

if ($type === 'bento') {
    if ($decor === 'print') {
        $price = (int)($settings['bento_print'] ?? 1800);
    } else {
        $price = (int)($settings['bento_text'] ?? 1600);
    }
} elseif ($type === 'small') {
    $price = (int)($settings['cake_small'] ?? 2500);
} elseif ($type === 'large') {
    $kg = floatval($weight);
    if ($kg < 1.5) $kg = 1.5;
    $price_per_kg = (int)($settings['cake_kg'] ?? 1900);
    $price = (int)round($kg * $price_per_kg);

    if ($decor === 'figures') {
        $fig_p = (int)($settings['decor_figures_price'] ?? 0);
        if ($fig_p > 0) {
            $price += $fig_p;
        } else {
            $exact = false;
        }
    } elseif ($decor === 'print') {
        $pr_p = (int)($settings['decor_print_price'] ?? 0);
        if ($pr_p > 0) {
            $price += $pr_p;
        } else {
            $exact = false;
        }
    }
}

if ($urgent) {
    $price += (int)($settings['urgent_fee'] ?? 500);
}

if ($delivery === 'delivery') {
    $free_kg = floatval($settings['delivery_free_from_kg'] ?? 5);
    $current_kg = ($type === 'large') ? floatval($weight) : 0.5;
    if ($current_kg < $free_kg) {
        $price += (int)($settings['delivery_price'] ?? 300);
    }
}

echo json_encode([
    'price' => $price,
    'exact' => $exact
]);
