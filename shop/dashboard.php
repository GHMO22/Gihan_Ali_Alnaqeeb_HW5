<?php
require 'config.php';
require_admin();   // للمدير فقط
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dash">
    <div class="dash-head">لوحة التحكم</div>
    <a class="dash-btn" href="add_product.php">انقر لاضافة منتج</a>
    <a class="dash-btn" href="users.php">انقر لادارة المستخدمين</a>
    <a class="dash-btn" href="products.php">انقر لعرض المنتجات</a>
    <div class="dash-gray">مرحباً <?= e($_SESSION['user']['username']) ?></div>
    <a class="dash-btn dash-logout" href="logout.php">تسجيل خروج</a>
</div>
</body>
</html>
