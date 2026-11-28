<?php
// /privacy.php
require_once __DIR__ . '/includes/db.php';

// Загружаем настройки для контактов в шапке/футере, если нужно
$settings = [];
foreach ($pdo->query("SELECT key_name, value FROM settings") as $row) {
    $settings[$row['key_name']] = $row['value'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Политика обработки персональных данных — Галинкинтортик</title>
<meta name="description" content="Политика конфиденциальности и обработки персональных данных домашней кондитерской Галинкинтортик.">
<link rel="icon" href="img/logo.webp">
<style>
:root{--ink:#35244a;--soft:#6e5d80;--violet:#7336c4;--violet-d:#5a27a0;--pink:#e0679f;--blush:#fdecf4;--lav:#efe6fa;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
*{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:70px}
body{margin:0;background:var(--cream);color:var(--ink);font:17px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
h1,h2,h3{font-family:"Palatino Linotype",Palatino,Georgia,serif;line-height:1.15;margin:0 0 .5em;font-weight:700}
h1{font-size:clamp(2rem,5vw,3rem)}h2{font-size:clamp(1.5rem,3vw,2rem)}h3{font-size:1.25rem}
p{margin:0.5em 0 1em}a{color:var(--violet)}
img{max-width:100%;display:block}
:focus-visible{outline:3px solid var(--pink);outline-offset:3px}
.wrap{max-width:1080px;margin:0 auto;padding:0 20px}
section{padding:40px 0}
header{position:sticky;top:0;z-index:20;background:rgba(255,250,247,.94);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.bar{display:flex;align-items:center;gap:16px;min-height:62px}
.brand{display:flex;align-items:center;gap:10px;font:700 1.15rem Georgia,serif;text-decoration:none;color:var(--ink)}
.brand img{width:40px;height:40px;border-radius:50%}
nav{margin-left:auto;display:flex;gap:20px}
nav a{text-decoration:none;color:var(--ink);font-weight:500}
.tel{font-weight:700;text-decoration:none;white-space:nowrap}
@media(max-width:860px){nav{display:none}.bar{justify-content:space-between}}
.content-card{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:32px;margin:32px 0}
ul{margin:0 0 1em 20px;padding:0}
li{margin-bottom:0.5em}
footer{padding:28px 0 90px;text-align:center;color:var(--soft);font-size:.9rem}
.btn{display:inline-block;border:0;border-radius:999px;padding:12px 24px;font:600 1rem system-ui,sans-serif;text-decoration:none;cursor:pointer;min-height:48px;transition:transform .15s,background .15s;background:var(--violet);color:#fff;margin-top:20px}
.btn:hover{background:var(--violet-d);transform:translateY(-2px)}
</style>
</head>
<body>
<header><div class="wrap bar">
<a class="brand" href="index.php"><img src="img/logo.webp" alt="">Галинкинтортик</a>
<nav aria-label="Разделы"><a href="index.php#prices">Цены</a><a href="index.php#works">Работы</a><a href="index.php#how">Как заказать</a><a href="index.php#reviews">Отзывы</a><a href="index.php#faq">Вопросы</a><a href="index.php#contacts">Контакты</a></nav>
<a class="tel" href="tel:<?= htmlspecialchars($settings['contacts_phone'] ?? '+79524870685') ?>"><?= htmlspecialchars($settings['contacts_phone'] ?? '+7 (952) 487-06-85') ?></a>
</div></header>

<main class="wrap">
<div class="content-card">
<h1>Политика обработки персональных данных</h1>
<p>Настоящая Политика в отношении обработки персональных данных (далее — Политика) действует в отношении всей информации, которую домашняя кондитерская «Галинкинтортик» может получить о Пользователе во время использования сайта.</p>

<h2>1. Общие положения</h2>
<p>1.1. Настоящая Политика разработана в соответствии с Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных» (далее — 152-ФЗ).</p>
<p>1.2. Оператором персональных данных является самозанятая Галина (далее — Оператор). Контактный телефон: <?= htmlspecialchars($settings['contacts_phone'] ?? '+7 (952) 487-06-85') ?>.</p>
<p>1.3. Использование сайта означает безоговорочное согласие Пользователя с настоящей Политикой и условиями обработки его персональных данных.</p>

<h2>2. Категории обрабатываемых персональных данных и цели их сбора</h2>
<p>2.1. Оператор собирает только те персональные данные, которые необходимы для связи с Пользователем и оформления заказа:</p>
<ul>
    <li>Имя Пользователя;</li>
    <li>Номер телефона;</li>
    <li>Текст пожеланий, выбранные параметры торта и дата заказа;</li>
    <li>Фотоматериалы и тексты отзывов (при добровольной публикации пользователем).</li>
</ul>
<p>2.2. Обработка персональных данных ограничивается достижением конкретных, заранее определенных и законных целей (связь с клиентом для согласования деталей заказа, доставка, публикация отзывов с согласия пользователя).</p>

<h2>3. Правовые основания и условия обработки персональных данных</h2>
<p>3.1. Обработка персональных данных осуществляется на основании согласия субъекта персональных данных на обработку его персональных данных (п. 1 ч. 1 ст. 6 152-ФЗ), предоставляемого Пользователем при отправке форм на сайте.</p>
<p>3.2. Оператор принимает необходимые организационные и технические меры для защиты персональных данных от неправомерного доступа.</p>

<h2>4. Сроки хранения и уничтожения персональных данных</h2>
<p>4.1. Персональные данные хранятся на защищенных носителях в целях выполнения обязательств по заказу и не передаются третьим лицам, за исключением случаев, предусмотренных законодательством РФ.</p>
<p>4.2. Пользователь может в любой момент отозвать свое согласие на обработку персональных данных, направив запрос на контакты кондитерской.</p>

<a href="index.php" class="btn">← Вернуться на главную</a>
</div>
</main>

<footer><div class="wrap">© Галинкинтортик, Великий Новгород | <a href="privacy.php">Политика конфиденциальности</a></div></footer>
</body>
</html>
