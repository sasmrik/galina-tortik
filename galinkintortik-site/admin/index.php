<?php
// /admin/index.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Считаем новые заявки и новые отзывы
$new_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'новая'")->fetchColumn();
$new_reviews = $pdo->query("SELECT COUNT(*) FROM reviews WHERE is_approved = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Админ-панель — Галинкинтортик</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:1100px;margin:30px auto;padding:0 20px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;margin-top:24px}
.card{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:24px;text-decoration:none;color:var(--ink);display:block;transition:transform .15s,border-color .15s}
.card:hover{transform:translateY(-3px);border-color:var(--violet)}
.card h2{margin:0 0 10px;font-family:Georgia,serif;color:var(--violet);font-size:1.5rem}
.badge{display:inline-block;background:var(--pink);color:#fff;padding:2px 10px;border-radius:999px;font-size:0.9rem;font-weight:700;margin-left:8px}
.btn{background:var(--pink);color:#fff;text-decoration:none;padding:10px 20px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center}
.btn:hover{background:#d0538d}
</style>
</head>
<body>
<header>
    <b>Галинкинтортик — Админ-панель</b>
    <div>
        <a href="logout.php" class="btn">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Добро пожаловать, Галина!</h1>
    <p>Выберите раздел для управления сайтом:</p>
    <div class="grid">
        <a href="orders.php" class="card">
            <h2>Заявки <?php if ($new_orders > 0): ?><span class="badge"><?= $new_orders ?></span><?php endif; ?></h2>
            <p>Просмотр заявок с сайта и смена статусов.</p>
        </a>
        <a href="reviews.php" class="card">
            <h2>Отзывы <?php if ($new_reviews > 0): ?><span class="badge"><?= $new_reviews ?></span><?php endif; ?></h2>
            <p>Модерация новых отзывов от клиентов.</p>
        </a>
        <a href="works.php" class="card">
            <h2>Каталог работ</h2>
            <p>Добавление, изменение и удаление фотографий работ.</p>
        </a>
        <a href="prices.php" class="card">
            <h2>Цены и условия</h2>
            <p>Редактирование цен на бенто, торты, доставку и срочность.</p>
        </a>
        <a href="fillings.php" class="card">
            <h2>Начинки</h2>
            <p>Управление списком начинок и их описаниями.</p>
        </a>
        <a href="faq.php" class="card">
            <h2>Вопросы и ответы (FAQ)</h2>
            <p>Редактирование часто задаваемых вопросов.</p>
        </a>
        <a href="contacts.php" class="card">
            <h2>Контакты и режим</h2>
            <p>Телефон, адрес, соцсети и часы работы по дням.</p>
        </a>
        <a href="dates.php" class="card">
            <h2>Занятые даты</h2>
            <p>Отметка в календаре дней, когда заказы не принимаются.</p>
        </a>
    </div>
</div>
</body>
</html>
