<?php
// /admin/works.php (Part 1)
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$msg = '';
$csrf = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        exit('CSRF token mismatch');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;
        $image_path = $_POST['existing_image'] ?? '';

        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['image']['tmp_name'];
            if ($_FILES['image']['size'] > 8 * 1024 * 1024) {
                $msg = 'Файл больше 8 МБ.';
            } else {
                $info = @getimagesize($tmp);
                if ($info !== false) {
                    $mime = $info['mime'];
                    $img = null;
                    if ($mime === 'image/jpeg') $img = imagecreatefromjpeg($tmp);
                    elseif ($mime === 'image/png') $img = imagecreatefrompng($tmp);
                    elseif ($mime === 'image/webp') $img = imagecreatefromwebp($tmp);

                    if ($img) {
                        $w = imagesx($img); $h = imagesy($img); $max = 1000;
                        if ($w > $max || $h > $max) {
                            if ($w > $h) { $nw = $max; $nh = (int)round($h * ($max / $w)); }
                            else { $nh = $max; $nw = (int)round($w * ($max / $h)); }
                            $nimg = imagecreatetruecolor($nw, $nh);
                            imagealphablending($nimg, false); imagesavealpha($nimg, true);
                            imagecopyresampled($nimg, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                            imagedestroy($img); $img = $nimg;
                        }
                        $filename = 'work_' . time() . '_' . mt_rand(1000, 9999) . '.webp';
                        $upload_dir = __DIR__ . '/../uploads/';
                        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                        imagewebp($img, $upload_dir . $filename, 85);
                        imagedestroy($img);
                        $image_path = 'uploads/' . $filename;
                    }
                }
            }
        }

        if (empty($msg)) {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO works (title, category, price, image, is_visible, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $category, $price, $image_path, $is_visible, $sort_order]);
            } else {
                $stmt = $pdo->prepare("UPDATE works SET title = ?, category = ?, price = ?, image = ?, is_visible = ?, sort_order = ? WHERE id = ?");
                $stmt->execute([$title, $category, $price, $image_path, $is_visible, $sort_order, $id]);
            }
            header('Location: works.php'); exit;
        }

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Каталог работ — Админка</title>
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
img.thumb{width:60px;height:60px;object-fit:cover;border-radius:10px}
form.inline{display:inline}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(30,15,50,.6);justify-content:center;align-items:center;padding:20px}
.modal-content{background:#fff;padding:30px;border-radius:var(--r);width:100%;max-width:500px;max-height:90vh;overflow-y:auto}
input,select,textarea{font:inherit;padding:12px;border:2px solid var(--line);border-radius:12px;width:100%;background:var(--cream);margin-top:6px;margin-bottom:14px}
label{font-weight:600;display:block}
</style>
</head>
<body>
<header>
    <b>Каталог работ</b>
    <div>
        <a href="index.php" class="btn btn-sec">← На главную</a>
        <a href="logout.php" class="btn btn-del">Выйти</a>
    </div>
</header>
<div class="wrap">
    <h1>Управление работами</h1>
    <?php if ($msg): ?><div style="color:var(--pink);font-weight:600;margin-bottom:14px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <button class="btn" onclick="openModal('add')">+ Добавить работу</button>

    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM works WHERE id = ?");
        $stmt->execute([(int)($_POST['id'] ?? 0)]);
        header('Location: works.php'); exit;
    }
}
$works = $pdo->query("SELECT * FROM works ORDER BY sort_order ASC, id DESC")->fetchAll();
?>


    <table>
        <tr>
            <th>Фото</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Цена</th>
            <th>Порядок</th>
            <th>Видимость</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($works as $w): ?>
        <tr>
            <td><img src="../<?= htmlspecialchars($w['image']) ?>" class="thumb" alt=""></td>
            <td><?= htmlspecialchars($w['title']) ?></td>
            <td><?= htmlspecialchars($w['category']) ?></td>
            <td><?= htmlspecialchars($w['price']) ?></td>
            <td><?= $w['sort_order'] ?></td>
            <td><?= $w['is_visible'] ? 'Показывать' : 'Скрыто' ?></td>
            <td>
                <button class="btn btn-sec" style="padding:8px 16px;min-height:auto;" onclick='editWork(<?= json_encode($w) ?>)'>Изменить</button>
                <form method="POST" class="inline" onsubmit="return confirm('Удалить работу?')">
                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $w['id'] ?>">
                    <button type="submit" class="btn btn-del" style="padding:8px 16px;min-height:auto;">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="modal" id="modal">
    <div class="modal-content">
        <h2 id="modalTitle">Добавить работу</h2>
        <form method="POST" enctype="multipart/form-data" id="workForm">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="formId" value="">
            <input type="hidden" name="existing_image" id="formExistingImage" value="">

            <label>Название <input type="text" name="title" id="formTitle" required></label>
            <label>Категория
                <select name="category" id="formCategory" required>
                    <option value="Бенто">Бенто</option>
                    <option value="Дни рождения">Дни рождения</option>
                    <option value="Детские">Детские</option>
                    <option value="Свадебные">Свадебные</option>
                    <option value="Праздники">Праздники</option>
                </select>
            </label>
            <label>Цена <input type="text" name="price" id="formPrice"></label>
            <label>Порядок <input type="number" name="sort_order" id="formSort" value="10"></label>
            <label>Фото <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
            <label style="display:flex;gap:10px;align-items:center;">
                <input type="checkbox" name="is_visible" id="formVisible" value="1" checked style="width:24px;height:24px;margin:0;"> Показывать
            </label>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="submit" class="btn">Сохранить</button>
                <button type="button" class="btn btn-sec" onclick="closeModal()">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(mode) {
    document.getElementById('modal').style.display = 'flex';
    if (mode === 'add') {
        document.getElementById('modalTitle').textContent = 'Добавить работу';
        document.getElementById('formAction').value = 'add';
        document.getElementById('workForm').reset();
        document.getElementById('formId').value = '';
        document.getElementById('formExistingImage').value = '';
    }
}
function editWork(w) {
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'Изменить работу';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = w.id;
    document.getElementById('formTitle').value = w.title;
    document.getElementById('formCategory').value = w.category;
    document.getElementById('formPrice').value = w.price;
    document.getElementById('formSort').value = w.sort_order;
    document.getElementById('formVisible').checked = w.is_visible == 1;
    document.getElementById('formExistingImage').value = w.image;
}
function closeModal() {
    document.getElementById('modal').style.display = 'none';
}
</script>
</body>
</html>
