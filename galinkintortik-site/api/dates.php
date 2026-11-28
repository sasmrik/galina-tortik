<?php
// /api/dates.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$stmt = $pdo->query("SELECT date FROM busy_dates");
$dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($dates);
