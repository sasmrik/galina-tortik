<?php
// /admin/login.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$msg = '';
$ip = $_SERVER['REMOTE_ADDR'];

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = 'Обновите страницу и попробуйте снова.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!check_rate_limit($pdo, $ip, 'admin_login', 5, 15)) {
            $msg = 'Слишком много неудачных попыток входа. Попробуйте через 15 минут.';
        } elseif (empty($username) || empty($password)) {
            $msg = 'Введите логин и пароль.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION['csrf_token']);
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_user'] = $admin['username'];
                header('Location: index.php');
                exit;
            } else {
                add_rate_limit($pdo, $ip, 'admin_login');
                $msg = 'Неверный логин или пароль.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Вход в админку — Галинкинтортик</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.5 system-ui,sans-serif;display:grid;place-items:center;min-height:100vh;padding:20px}
.box{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:36px;width:100%;max-width:440px;box-shadow:0 10px 30px rgba(115,54,196,.1)}
h1{font-family:Georgia,serif;margin-top:0;color:var(--violet);font-size:2rem}
form{display:grid;gap:16px}
label{display:grid;gap:8px;font-weight:600;font-size:1rem}
input{padding:14px;border:2px solid var(--line);border-radius:12px;font:inherit;background:var(--cream)}
input:focus{border-color:var(--violet);outline:0}
.btn{background:var(--violet);color:#fff;border:0;padding:14px 24px;border-radius:999px;font:600 1.1rem system-ui;cursor:pointer;min-height:48px}
.btn:hover{background:#5a27a0}
.msg{padding:14px;border-radius:12px;background:var(--blush);color:var(--pink);font-weight:600;margin-bottom:16px}
</style>
</head>
<body>
<div class="box">
    <h1>Вход в админку</h1>
    <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
        <label>Логин <input type="text" name="username" required autofocus></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button type="submit" class="btn">Войти</button>
    </form>
</div>
</body>
</html>

