<?php
// /admin/orders.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$csrf = generate_csrf_token();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) exit('CSRF mismatch');
    $id = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? 'новая');

    if (in_array($status, ['новая', 'в работе', 'готово'])) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
    header('Location: orders.php'); exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Заявки с сайта — Админка</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:1200px;margin:30px auto;padding:0 20px}
.btn{background:var(--violet);color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center;border:0;cursor:pointer}
.btn:hover{background:#5a27a0}
.btn-sec{background:#fff;color:var(--violet);border:2px solid var(--violet)}
.btn-del{background:var(--pink)}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:var(--r);overflow:hidden;margin-top:20px;border:1px solid var(--line)}
th,td{padding:14px 18px;text-align:left;border-bottom:1px solid var(--line);vertical-align:top}
th{background:#efe6fa;color:var(--ink)}
select{font:inherit;padding:8px;border-radius:8px;border:2px solid var(--line);background:var(--cream)}
</style>
</head>
<body>
<header>
    <b>Заявки с сайта</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Список заявок</h1>
    <table>
        <tr>
            <th>ID / Дата</th>
            <th>Клиент</th>
            <th>Торт / Начинка / Декор</th>
            <th>Дата и доставка</th>
            <th>Сумма</th>
            <th>Статус</th>
        </tr>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><b>#<?= $o['id'] ?></b><br><small><?= $o['created_at'] ?></small></td>
            <td><b><?= htmlspecialchars($o['client_name']) ?></b><br><a href="tel:<?= htmlspecialchars($o['client_phone']) ?>"><?= htmlspecialchars($o['client_phone']) ?></a></td>
            <td>
                <b>Тип:</b> <?= htmlspecialchars($o['cake_type']) ?><br>
                <b>Вес:</b> <?= htmlspecialchars($o['weight']) ?><br>
                <b>Начинка:</b> <?= htmlspecialchars($o['filling']) ?><br>
                <b>Декор:</b> <?= htmlspecialchars($o['decor']) ?><br>
                <?php if ($o['comment']): ?><b>Комментарий:</b> <?= htmlspecialchars($o['comment']) ?><?php endif; ?>
            </td>
            <td>
                <b>Дата:</b> <?= htmlspecialchars($o['date']) ?><?= $o['is_urgent'] ? ' <span style="color:var(--pink);font-weight:700;">(Срочно)</span>' : '' ?><br>
                <b>Доставка:</b> <?= htmlspecialchars($o['delivery']) ?>
            </td>
            <td><b><?= $o['total_price'] ?> ₽</b></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="новая" <?= $o['status'] === 'новая' ? 'selected' : '' ?>>Новая</option>
                        <option value="в работе" <?= $o['status'] === 'в работе' ? 'selected' : '' ?>>В работе</option>
                        <option value="готово" <?= $o['status'] === 'готово' ? 'selected' : '' ?>>Готово</option>
                    </select>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
