<?php
require 'config.php';
require_login();   // أي مستخدم مسجل (admin أو enduser)

$products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll();
$isAdmin = $_SESSION['user']['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>واجهة عرض منتجات المحل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="shop-wrap">
    <div class="title-box">واجهة عرض منتجات المحل</div>

    <!-- عرض فقط: لا توجد أزرار تعديل أو حذف ولا لوحة تحكم للمستخدم العادي -->
    <table class="plain-table">
        <tr>
            <th>اسم المنتج</th>
            <th>سعر المنتج</th>
            <th>كوبون الخصم</th>
            <th>المبلغ المتبقي</th>
            <th>صورة المنتج</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['price'] + 0) ?></td>
            <td><?= e($p['coupon'] + 0) ?></td>
            <td><?= e($p['remaining'] + 0) ?></td>
            <td>
                <?php if ($p['image']): ?>
                    <img src="uploads/<?= e($p['image']) ?>" alt="">
                <?php else: ?>
                    صورة
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$products): ?>
            <tr><td colspan="5">لا توجد منتجات حالياً</td></tr>
        <?php endif; ?>
    </table>

    <div class="actions" style="margin-top:15px">
        <?php if ($isAdmin): ?>
            <a class="btn btn-gray btn-small" href="dashboard.php">لوحة التحكم</a>
        <?php endif; ?>
        <a class="btn btn-red btn-small" href="logout.php">تسجيل خروج</a>
    </div>
</div>
</body>
</html>
