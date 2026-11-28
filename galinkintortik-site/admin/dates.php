<?php
// /admin/dates.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$csrf = generate_csrf_token();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) exit('CSRF mismatch');
    $date = trim($_POST['date'] ?? '');
    $action = $_POST['action'] ?? '';

    if (!empty($date)) {
        if ($action === 'busy') {
            $stmt = $pdo->prepare("INSERT IGNORE INTO busy_dates (date, reason) VALUES (?, 'Занято')");
            $stmt->execute([$date]);
        } elseif ($action === 'free') {
            $stmt = $pdo->prepare("DELETE FROM busy_dates WHERE date = ?");
            $stmt->execute([$date]);
        }
    }
    header('Location: dates.php'); exit;
}

$busy_rows = $pdo->query("SELECT date FROM busy_dates")->fetchAll(PDO::FETCH_COLUMN);
$busy_map = array_flip($busy_rows);

// Календарь на 3 месяца вперед (текущий и след 2)
$current_year = (int)date('Y');
$current_month = (int)date('n');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Занятые даты — Админка</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:900px;margin:30px auto;padding:0 20px}
.btn{background:var(--violet);color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center;border:0;cursor:pointer}
.btn:hover{background:#5a27a0}
.btn-sec{background:#fff;color:var(--violet);border:2px solid var(--violet)}
.btn-del{background:var(--pink)}
.calendars{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;margin-top:20px}
.cal-box{background:#fff;padding:20px;border-radius:var(--r);border:1px solid var(--line)}
.cal-box h3{margin-top:0;text-align:center;font-family:Georgia,serif;color:var(--violet)}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center}
.cal-grid div{padding:8px 0;font-size:0.9rem;font-weight:600}
.day{padding:10px 0;border-radius:8px;cursor:pointer;border:1px solid var(--line);background:var(--cream);font-weight:600}
.day.busy{background:var(--pink);color:#fff;border-color:var(--pink)}
.day.mon{opacity:0.4;background:#eee;cursor:not-allowed}
</style>
</head>
<body>
<header>
    <b>Занятые даты</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Календарь занятых дат</h1>
    <p>Нажмите на день в календаре, чтобы отметить его занятым (розовый) или свободным (кремовый). Понедельники — выходные.</p>

    <div class="calendars">
        <?php
        for ($i = 0; $i < 3; $i++) {
            $m = $current_month + $i;
            $y = $current_year;
            if ($m > 12) { $m -= 12; $y++; }
            
            $first_day_timestamp = mktime(0, 0, 0, $m, 1, $y);
            $days_in_month = date('t', $first_day_timestamp);
            $month_name = ['январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'][$m - 1];
            $start_dow = date('N', $first_day_timestamp); // 1 (Mon) to 7 (Sun)
            ?>
            <div class="cal-box">
                <h3><?= ucfirst($month_name) ?> <?= $y ?></h3>
                <div class="cal-grid">
                    <div>Пн</div><div>Вт</div><div>Ср</div><div>Чт</div><div>Пт</div><div>Сб</div><div>Вс</div>
                    <?php
                    for ($space = 1; $space < $start_dow; $space++) {
                        echo '<div></div>';
                    }
                    for ($d = 1; $d <= $days_in_month; $d++) {
                        $date_str = sprintf('%04d-%02d-%02d', $y, $m, $d);
                        $timestamp = mktime(0, 0, 0, $m, $d, $y);
                        $dow = date('N', $timestamp);
                        $is_busy = isset($busy_map[$date_str]);
                        $is_mon = ($dow == 1);

                        $class = 'day';
                        if ($is_busy) $class .= ' busy';
                        if ($is_mon) $class .= ' mon';

                        $action = $is_busy ? 'free' : 'busy';
                        echo "<form method='POST' style='display:inline'>";
                        echo "<input type='hidden' name='csrf_token' value='{$csrf}'>";
                        echo "<input type='hidden' name='date' value='{$date_str}'>";
                        echo "<input type='hidden' name='action' value='{$action}'>";
                        echo "<button type='submit' class='{$class}' " . ($is_mon ? 'disabled' : '') . ">{$d}</button>";
                        echo "</form>";
                    }
                    ?>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>
</body>
</html>
