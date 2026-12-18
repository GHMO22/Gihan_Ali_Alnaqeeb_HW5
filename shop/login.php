<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $st->execute([$username]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];
        // admin → لوحة التحكم ، enduser → واجهة المنتجات فقط
        if ($user['role'] === 'admin') {
            header('Location: dashboard.php');
        } else {
            header('Location: shop.php');
        }
        exit;
    }
    $error = 'اسم المستخدم أو كلمة السر غير صحيحة';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:420px">
    <div class="card">
        <h2>تسجيل الدخول</h2>
        <?php if ($error): ?><div class="msg-err"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required>
            <label>كلمة السر</label>
            <input type="password" name="password" required>
            <button class="btn" type="submit" style="width:100%">دخول</button>
        </form>
    </div>
</div>
</body>
</html>
