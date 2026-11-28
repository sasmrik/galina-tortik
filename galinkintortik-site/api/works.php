<?php
// /api/works.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$stmt = $pdo->query("SELECT title, category, price, image FROM works WHERE is_visible = 1 ORDER BY sort_order ASC, id DESC");
$works = $stmt->fetchAll();

echo json_encode($works);
