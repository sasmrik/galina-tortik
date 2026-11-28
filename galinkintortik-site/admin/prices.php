<?php
// /admin/prices.php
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
        'bento_text', 'bento_print', 'cake_small', 'cake_kg',
        'urgent_fee', 'delivery_price', 'delivery_free_from_kg',
        'decor_figures_price', 'decor_print_price', 'prepayment'
    ];

    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $val = trim($_POST[$k]);
            $stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key_name = ?");
            $stmt->execute([$val, $k]);
        }
    }
    $msg = 'Цены успешно обновлены!';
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
<title>Цены и условия — Админка</title>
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
</style>
</head>
<body>
<header>
    <b>Цены и условия</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Редактирование цен</h1>
    <?php if ($msg): ?><div style="color:var(--violet);font-weight:600;margin-bottom:14px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="POST" class="box">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        
        <label>Бенто с надписью (₽)
            <input type="number" name="bento_text" value="<?= htmlspecialchars($settings['bento_text'] ?? '1600') ?>" required>
        </label>
        <label>Бенто с рисунком / фотопечатью (₽)
            <input type="number" name="bento_print" value="<?= htmlspecialchars($settings['bento_print'] ?? '1800') ?>" required>
        </label>
        <label>Торт 1–1,2 кг (₽)
            <input type="number" name="cake_small" value="<?= htmlspecialchars($settings['cake_small'] ?? '2500') ?>" required>
        </label>
        <label>Торт от 1,5 кг — цена за 1 кг (₽)
            <input type="number" name="cake_kg" value="<?= htmlspecialchars($settings['cake_kg'] ?? '1900') ?>" required>
        </label>
        <label>Срочный заказ на следующий день — доплата (₽)
            <input type="number" name="urgent_fee" value="<?= htmlspecialchars($settings['urgent_fee'] ?? '500') ?>" required>
        </label>
        <label>Доставка платная (₽)
            <input type="number" name="delivery_price" value="<?= htmlspecialchars($settings['delivery_price'] ?? '300') ?>" required>
        </label>
        <label>Бесплатная доставка от (кг)
            <input type="number" step="0.5" name="delivery_free_from_kg" value="<?= htmlspecialchars($settings['delivery_free_from_kg'] ?? '5') ?>" required>
        </label>
        <label>Доплата за фигурки (0 = уточнять у кондитера)
            <input type="number" name="decor_figures_price" value="<?= htmlspecialchars($settings['decor_figures_price'] ?? '0') ?>" required>
        </label>
        <label>Доплата за фотопечать (0 = уточнять у кондитера)
            <input type="number" name="decor_print_price" value="<?= htmlspecialchars($settings['decor_print_price'] ?? '0') ?>" required>
        </label>
        <label>Сумма предоплаты (₽)
            <input type="number" name="prepayment" value="<?= htmlspecialchars($settings['prepayment'] ?? '1000') ?>" required>
        </label>

        <button type="submit" class="btn">Сохранить цены</button>
    </form>
</div>
</body>
</html>
