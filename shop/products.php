
<?php
require 'config.php';
require_admin();

$products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll();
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

<div class="container">

    <div class="products-panel">

        <div class="title-box">
            واجهة عرض منتجات المحل
        </div>

        <table class="products-table">

            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>سعر المنتج</th>
                    <th>كوبون الخصم</th>
                    <th>المبلغ المتبقي</th>
                    <th>صورة المنتج</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>

                    <td><?= e($p['name']) ?></td>

                    <td><?= e($p['price'] + 0) ?></td>

                    <td><?= e($p['coupon'] + 0) ?></td>

                    <td><?= e($p['remaining'] + 0) ?></td>

                    <td>
                        <?php if ($p['image']): ?>
                            <img src="uploads/<?= e($p['image']) ?>"
                                 alt="صورة المنتج"
                                 class="product-image">
                        <?php else: ?>
                            صورة المنتج
                        <?php endif; ?>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

        <?php if (!$products): ?>
            <p style="text-align:center">لا توجد منتجات بعد</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>
