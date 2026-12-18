<?php
require 'config.php';
require_admin();

$msg = '';
$error = '';

// حذف مستخدم
if (isset($_POST['delete_id'])) {
    $did = (int)$_POST['delete_id'];
    if ($did === (int)$_SESSION['user']['id']) {
        $error = 'لا يمكنك حذف حسابك الحالي';
    } else {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$did]);
        $msg = 'تم حذف المستخدم';
    }
}

// إضافة مستخدم
if (isset($_POST['save'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'يرجى إدخال اسم المستخدم وكلمة السر';
    } elseif (!in_array($role, ['admin', 'enduser'], true)) {
        $error = 'نوع الحساب غير صحيح';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetchColumn() > 0) {
            $error = 'اسم المستخدم موجود مسبقاً';
        } else {
            $st = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $st->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
            $msg = 'تم إنشاء الحساب بنجاح';
        }
    }
}

$users = $pdo->query("SELECT id, username, role FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:600px">
    <div class="card">
        <h2>إدارة المستخدمين</h2>
        <?php if ($msg): ?><div class="msg-ok"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="msg-err"><?= e($error) ?></div><?php endif; ?>

        <form method="post">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required>

            <label>كلمة السر</label>
            <input type="password" name="password" required>

            <label>نوع الحساب</label>
            <select name="role">
                <option value="admin">admin</option>
                <option value="enduser">enduser</option>
            </select>

            <button class="btn btn-green" type="submit" name="save">حفظ</button>
            <a class="btn btn-gray" href="dashboard.php">رجوع</a>
        </form>
    </div>

    <div class="card">
        <h2>المستخدمون الحاليون</h2>
        <table>
            <tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>حذف</th></tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['role']) ?></td>
                <td>
                    <?php if ((int)$u['id'] !== (int)$_SESSION['user']['id']): ?>
                    <form class="inline" method="post" onsubmit="return confirm('حذف هذا المستخدم؟');">
                        <input type="hidden" name="delete_id" value="<?= (int)$u['id'] ?>">
                        <button class="btn btn-red btn-small" type="submit">حذف</button>
                    </form>
                    <?php else: ?>-<?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
