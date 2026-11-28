<?php
// /install.php (Complete installer)
require_once __DIR__ . '/includes/auth.php';

$lock = __DIR__ . '/installed.lock';
if (is_file($lock)) { http_response_code(403); exit('Установка уже выполнена. Удалите install.php.'); }

$msg = ''; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = trim($_POST['db_host'] ?? 'localhost');
    $db_name = trim($_POST['db_name'] ?? '');
    $db_user = trim($_POST['db_user'] ?? '');
    $db_pass = $_POST['db_pass'] ?? '';
    $admin_user = trim($_POST['admin_user'] ?? '');
    $admin_pass = $_POST['admin_pass'] ?? '';
    $admin_email = trim($_POST['admin_email'] ?? '');

    if (empty($db_name) || empty($db_user) || empty($admin_user) || empty($admin_pass) || empty($admin_email)) {
        $msg = 'Заполните все обязательные поля.';
    } elseif (mb_strlen($admin_pass) < 10) {
        $msg = 'Пароль администратора должен содержать не менее 10 символов.';
    } else {
        try {
            $pdo_test = new PDO("mysql:host={$db_host};charset=utf8mb4", $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo_test->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo_test->exec("USE `{$db_name}`");
            $sql_content = file_get_contents(__DIR__ . '/sql/schema.sql');
            if ($sql_content) {
                foreach (preg_split('/;\s*[\r\n]+/', $sql_content) as $q) {
                    $q = trim($q);
                    if (!empty($q)) $pdo_test->exec($q);
                }
            }

            // Проверяем, есть ли уже админ
            $check_admin = $pdo_test->query("SELECT COUNT(*) FROM admins")->fetchColumn();
            if ($check_admin > 0) {
                $msg = 'Администратор уже создан';
            } else {
                $hash = password_hash($admin_pass, PASSWORD_DEFAULT);
                $stmt = $pdo_test->prepare("INSERT INTO `admins` (`username`, `password_hash`) VALUES (?, ?)");
                $stmt->execute([$admin_user, $hash]);

                $config_code = "<?php\nreturn [\n" .
                    "    'db_host' => " . var_export($db_host, true) . ",\n" .
                    "    'db_name' => " . var_export($db_name, true) . ",\n" .
                    "    'db_user' => " . var_export($db_user, true) . ",\n" .
                    "    'db_pass' => " . var_export($db_pass, true) . ",\n" .
                    "    'admin_email' => " . var_export($admin_email, true) . ",\n" .
                    "    'smtp_enabled' => false,\n    'smtp_host' => '',\n    'smtp_port' => 465,\n    'smtp_user' => '',\n    'smtp_pass' => ''\n];\n";
                file_put_contents(__DIR__ . '/config.php', $config_code);

                file_put_contents($lock, date('Y-m-d H:i:s'));
                $success = true;
                if (!@unlink(__FILE__)) {
                    $msg = 'Установка успешно завершена! Удалите файл install.php вручную через FTP или файловый менеджер хостинга.';
                } else {
                    $msg = 'Установка успешно завершена!';
                }
            }
        } catch (Exception $e) { $msg = 'Ошибка: ' . $e->getMessage(); }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Установка — Галинкинтортик</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:16px/1.5 system-ui,sans-serif;display:grid;place-items:center;min-height:100vh;padding:20px}
.box{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:32px;width:100%;max-width:520px;box-shadow:0 10px 30px rgba(115,54,196,.1)}
h1{font-family:Georgia,serif;margin-top:0;color:var(--violet)}
form{display:grid;gap:14px}
label{display:grid;gap:6px;font-weight:600;font-size:.9rem}
input{padding:10px 14px;border:2px solid var(--line);border-radius:10px;font:inherit;background:var(--cream)}
input:focus{border-color:var(--violet);outline:0}
.btn{background:var(--violet);color:#fff;border:0;padding:14px;border-radius:999px;font:600 1rem system-ui;cursor:pointer}
.msg{padding:12px;border-radius:10px;background:var(--blush);color:var(--pink);font-weight:600;margin-bottom:14px}
.ok{background:#eaf8ed;color:#2fa55a}
</style>
</head>
<body>
<div class="box">
    <h1>Установка «Галинкинтортик»</h1>
    <?php if ($msg): ?><div class="msg <?= $success ? 'ok' : '' ?>"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($success): ?>
        <p>Сайт настроен.</p>
        <a href="admin/login.php" class="btn" style="display:block;text-align:center;text-decoration:none;">Перейти в админку</a>
    <?php else: ?>
        <form method="POST">
            <h3>MySQL</h3>
            <label>Хост <input type="text" name="db_host" value="localhost" required></label>
            <label>База данных <input type="text" name="db_name" value="galinkintortik" required></label>
            <label>Пользователь <input type="text" name="db_user" required></label>
            <label>Пароль <input type="password" name="db_pass" value=""></label>
            <h3>Администратор</h3>
            <label>Логин <input type="text" name="admin_user" value="admin" required></label>
            <label>Пароль (мин. 10 симв.) <input type="password" name="admin_pass" required minlength="10"></label>
            <label>Email <input type="email" name="admin_email" placeholder="galina@galinkintortik.ru" required></label>
            <button type="submit" class="btn">Установить</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>



