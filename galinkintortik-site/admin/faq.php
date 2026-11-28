<?php
// /admin/faq.php (Part 1)
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$csrf = generate_csrf_token();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) exit('CSRF mismatch');
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $question = trim($_POST['question'] ?? '');
        $answer = trim($_POST['answer'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;
        if (!empty($question)) {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO faq (question, answer, sort_order, is_visible) VALUES (?, ?, ?, ?)");
                $stmt->execute([$question, $answer, $sort_order, $is_visible]);
            } else {
                $stmt = $pdo->prepare("UPDATE faq SET question = ?, answer = ?, sort_order = ?, is_visible = ? WHERE id = ?");
                $stmt->execute([$question, $answer, $sort_order, $is_visible, $id]);
            }
            header('Location: faq.php'); exit;
        }
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM faq WHERE id = ?");
        $stmt->execute([(int)($_POST['id'] ?? 0)]);

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Вопросы и ответы — Админка</title>
<style>
:root{--ink:#35244a;--violet:#7336c4;--pink:#e0679f;--blush:#fdecf4;--cream:#fffaf7;--line:#e4d6f2;--r:18px}
body{margin:0;background:var(--cream);color:var(--ink);font:18px/1.6 system-ui,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
header b{font-family:Georgia,serif;font-size:1.4rem;color:var(--violet)}
.wrap{max-width:1000px;margin:30px auto;padding:0 20px}
.btn{background:var(--violet);color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;min-height:48px;display:inline-flex;align-items:center;border:0;cursor:pointer}
.btn:hover{background:#5a27a0}
.btn-sec{background:#fff;color:var(--violet);border:2px solid var(--violet)}
.btn-del{background:var(--pink)}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:var(--r);overflow:hidden;margin-top:20px;border:1px solid var(--line)}
th,td{padding:14px 18px;text-align:left;border-bottom:1px solid var(--line)}
th{background:#efe6fa;color:var(--ink)}
form.inline{display:inline}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(30,15,50,.6);justify-content:center;align-items:center;padding:20px}
.modal-content{background:#fff;padding:30px;border-radius:var(--r);width:100%;max-width:500px}
input,textarea{font:inherit;padding:12px;border:2px solid var(--line);border-radius:12px;width:100%;background:var(--cream);margin-top:6px;margin-bottom:14px}
label{font-weight:600;display:block}
</style>
</head>
<body>
<header>
    <b>Вопросы и ответы (FAQ)</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Управление FAQ</h1>
    <button class="btn" onclick="openModal('add')">+ Добавить вопрос</button>
    <table>
        <tr><th>Вопрос</th><th>Ответ</th><th>Порядок</th><th>Видимость</th><th>Действия</th></tr>
        <?php foreach ($faqs as $f): ?>
        <tr>
            <td><b><?= htmlspecialchars($f['question']) ?></b></td>
            <td><?= htmlspecialchars($f['answer']) ?></td>
            <td><?= $f['sort_order'] ?></td>
            <td><?= $f['is_visible'] ? 'Виден' : 'Скрыт' ?></td>
            <td>
                <button class="btn btn-sec" style="padding:8px 16px;min-height:auto;" onclick='editItem(<?= json_encode($f) ?>)'>Изменить</button>
                <form method="POST" class="inline" onsubmit="return confirm('Удалить вопрос?')">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                    <button type="submit" class="btn btn-del" style="padding:8px 16px;min-height:auto;">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="modal" id="modal">
    <div class="modal-content">
        <h2 id="modalTitle">Добавить вопрос</h2>
        <form method="POST" id="itemForm">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="formId" value="">
            <label>Вопрос <input type="text" name="question" id="formQ" required></label>
            <label>Ответ <textarea name="answer" id="formA" rows="4" required></textarea></label>
            <label>Порядок <input type="number" name="sort_order" id="formSort" value="10"></label>
            <label style="display:flex;gap:10px;align-items:center;">
                <input type="checkbox" name="is_visible" id="formVisible" value="1" checked style="width:22px;height:22px;margin:0;"> Показывать на сайте
            </label>
            <div style="display:flex;gap:10px;margin-top:15px;">
                <button type="submit" class="btn">Сохранить</button>
                <button type="button" class="btn btn-sec" onclick="closeModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>
<script>
function openModal(mode) {
    document.getElementById('modal').style.display = 'flex';
    if(mode==='add'){
        document.getElementById('modalTitle').textContent='Добавить вопрос';
        document.getElementById('formAction').value='add';
        document.getElementById('itemForm').reset();
        document.getElementById('formId').value='';
    }
}
function editItem(item) {
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('modalTitle').textContent='Изменить вопрос';
    document.getElementById('formAction').value='edit';
    document.getElementById('formId').value=item.id;
    document.getElementById('formQ').value=item.question;
    document.getElementById('formA').value=item.answer;
    document.getElementById('formSort').value=item.sort_order;
    document.getElementById('formVisible').checked=item.is_visible==1;
}
function closeModal(){ document.getElementById('modal').style.display = 'none'; }
</script>
</body>
</html>

        header('Location: faq.php'); exit;
    }
}
$faqs = $pdo->query("SELECT * FROM faq ORDER BY sort_order ASC, id DESC")->fetchAll();
?>
