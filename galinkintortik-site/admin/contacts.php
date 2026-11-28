<?php
// /admin/contacts.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$msg = '';
$csrf = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        exit('CSRF token mismatch');
    }

    $keys = [
        'contacts_phone', 'contacts_address', 'contacts_vk', 'contacts_vk_chat', 'contacts_max',
        'hours_mon_open', 'hours_mon_close', 'hours_mon_closed',
        'hours_tue_open', 'hours_tue_close', 'hours_tue_closed',
        'hours_wed_open', 'hours_wed_close', 'hours_wed_closed',
        'hours_thu_open', 'hours_thu_close', 'hours_thu_closed',
        'hours_fri_open', 'hours_fri_close', 'hours_fri_closed',
        'hours_sat_open', 'hours_sat_close', 'hours_sat_closed',
        'hours_sun_open', 'hours_sun_close', 'hours_sun_closed',
    ];

    foreach ($keys as $k) {
        $val = isset($_POST[$k]) ? trim($_POST[$k]) : '0';
        if (strpos($k, '_closed') !== false) {
            $val = isset($_POST[$k]) ? '1' : '0';
        }
        $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key_name = ?");
        $stmt->execute([$val, $k]);
    }
    $msg = 'Контакты и режим работы обновлены!';
}

$settings = [];
$stmt = $pdo->query("SELECT key_name, value FROM settings");
while ($r = $stmt->fetch()) {
    $settings[$r['key_name']] = $r['value'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Контакты и режим — Админка</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:800px;margin:30px auto;padding:0 20px}
.btn{background:var(--violet);color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center;border:0;cursor:pointer}
.btn:hover{background:#5a27a0}
.btn-sec{background:#fff;color:var(--violet);border:2px solid var(--violet)}
.btn-del{background:var(--pink)}
form.box{background:#fff;padding:30px;border-radius:var(--r);border:1px solid var(--line);display:grid;gap:20px;margin-top:20px}
label{font-weight:600;display:grid;gap:6px}
input{font:inherit;padding:12px;border:2px solid var(--line);border-radius:12px;background:var(--cream);width:100%}
input:focus{border-color:var(--violet);outline:0}
.day-row{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:10px;align-items:center;background:var(--lav,#efe6fa);padding:12px;border-radius:12px}
</style>
</head>
<body>
<header>
    <b>Контакты и режим работы</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Контакты и часы работы</h1>
    <?php if ($msg): ?><div style="color:var(--violet);font-weight:600;margin-bottom:14px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="POST" class="box">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        
        <label>Телефон <input type="text" name="contacts_phone" value="<?= htmlspecialchars($settings['contacts_phone'] ?? '') ?>" required></label>
        <label>Адрес <input type="text" name="contacts_address" value="<?= htmlspecialchars($settings['contacts_address'] ?? '') ?>" required></label>
        <label>Ссылка VK страница <input type="text" name="contacts_vk" value="<?= htmlspecialchars($settings['contacts_vk'] ?? '') ?>" required></label>
        <label>Ссылка VK чат <input type="text" name="contacts_vk_chat" value="<?= htmlspecialchars($settings['contacts_vk_chat'] ?? '') ?>" required></label>
        <label>Ссылка MAX <input type="text" name="contacts_max" value="<?= htmlspecialchars($settings['contacts_max'] ?? '') ?>" required></label>

        <h3>Режим работы по дням</h3>
        
        <?php
        $days = [
            'mon' => 'Понедельник',
            'tue' => 'Вторник',
            'wed' => 'Среда',
            'thu' => 'Четверг',
            'fri' => 'Пятница',
            'sat' => 'Суббота',
            'sun' => 'Воскресенье'
        ];
        foreach ($days as $k => $title):
            $open = $settings["hours_{$k}_open"] ?? '';
            $close = $settings["hours_{$k}_close"] ?? '';
            $closed = ($settings["hours_{$k}_closed"] ?? '0') === '1';
        ?>
        <div class="day-row">
            <b><?= $title ?></b>
            <label>С <input type="time" name="hours_<?= $k ?>_open" value="<?= htmlspecialchars($open) ?>"></label>
            <label>До <input type="time" name="hours_<?= $k ?>_close" value="<?= htmlspecialchars($close) ?>"></label>
            <label style="display:flex;align-items:center;gap:6px;font-weight:normal;">
                <input type="checkbox" name="hours_<?= $k ?>_closed" value="1" <?= $closed ? 'checked' : '' ?> style="width:22px;height:22px;"> Выходной
            </label>
        </div>
        <?php endforeach; ?>

        <button type="submit" class="btn" style="margin-top:10px;">Сохранить изменения</button>
    </form>
</div>
</body>
</html>
