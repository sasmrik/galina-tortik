<?php
// /admin/reviews.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$csrf = generate_csrf_token();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) exit('CSRF mismatch');
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE reviews SET is_approved = 1 WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'hide') {
        $stmt = $pdo->prepare("UPDATE reviews SET is_approved = 0 WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: reviews.php'); exit;
}
$reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Модерация отзывов — Админка</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:1100px;margin:30px auto;padding:0 20px}
.btn{background:var(--violet);color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center;border:0;cursor:pointer}
.btn:hover{background:#5a27a0}
.btn-sec{background:#fff;color:var(--violet);border:2px solid var(--violet)}
.btn-del{background:var(--pink)}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:var(--r);overflow:hidden;margin-top:20px;border:1px solid var(--line)}
th,td{padding:14px 18px;text-align:left;border-bottom:1px solid var(--line)}
th{background:#efe6fa;color:var(--ink)}
form.inline{display:inline}
img.thumb{width:60px;height:60px;object-fit:cover;border-radius:10px}
</style>
</head>
<body>
<header>
    <b>Отзывы клиентов</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Модерация отзывов</h1>
    <table>
        <tr><th>Имя</th><th>Оценка</th><th>Текст</th><th>Фото</th><th>Статус</th><th>Действия</th></tr>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><b><?= htmlspecialchars($r['name']) ?></b><br><small><?= $r['created_at'] ?></small></td>
            <td><?= $r['rating'] ?> / 5</td>
            <td><?= nl2br(htmlspecialchars($r['text'])) ?></td>
            <td><?php if ($r['photo']): ?><img src="../<?= htmlspecialchars($r['photo']) ?>" class="thumb" alt=""><?php endif; ?></td>
            <td><?= $r['is_approved'] ? '<span style="color:#2fa55a;font-weight:600;">Опубликован</span>' : '<span style="color:#e0679f;font-weight:600;">На модерации</span>' ?></td>
            <td>
                <form method="POST" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <?php if (!$r['is_approved']): ?>
                        <button type="submit" name="action" value="approve" class="btn" style="padding:8px 14px;min-height:auto;">Опубликовать</button>
                    <?php else: ?>
                        <button type="submit" name="action" value="hide" class="btn btn-sec" style="padding:8px 14px;min-height:auto;">Скрыть</button>
                    <?php endif; ?>
                    <button type="submit" name="action" value="delete" class="btn btn-del" style="padding:8px 14px;min-height:auto;" onclick="return confirm('Удалить отзыв?')">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
