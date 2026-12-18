<?php
require 'config.php';
require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $price  = (float)($_POST['price'] ?? 0);
    $coupon = (float)($_POST['coupon'] ?? 0);

    if ($name === '' || $price <= 0) {
        $error = 'يرجى إدخال اسم المنتج وسعر صحيح';
    } elseif ($coupon < 0 || $coupon > $price) {
        $error = 'كوبون الخصم يجب أن يكون بين 0 وسعر المنتج';
    } else {
        $remaining = $price - $coupon;            // المبلغ المتبقي = السعر - الخصم
        $image = save_image($_FILES['image'] ?? []);

        $st = $pdo->prepare(
            "INSERT INTO products (name, price, coupon, remaining, image) VALUES (?, ?, ?, ?, ?)"
        );
        $st->execute([$name, $price, $coupon, $remaining, $image]);

        // بعد الحفظ تظهر البيانات في واجهة المنتجات
        header('Location: products.php?msg=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إضافة منتج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h2>واجهة إضافة منتج</h2>
        <?php if ($error): ?><div class="msg-err"><?= e($error) ?></div><?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label>اسم المنتج</label>
            <input type="text" name="name" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" id="price" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" id="coupon" value="0" required>

            <label>المبلغ المتبقي</label>
            <input type="number" id="remaining" readonly>

            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/*">

            <button class="btn btn-green" type="submit">حفظ</button>
            <a class="btn btn-gray" href="dashboard.php">رجوع</a>
        </form>
    </div>
</div>

<script>
// حساب المبلغ المتبقي تلقائياً أثناء الكتابة
const price = document.getElementById('price');
const coupon = document.getElementById('coupon');
const remaining = document.getElementById('remaining');
function calc() {
    remaining.value = (parseFloat(price.value || 0) - parseFloat(coupon.value || 0)).toFixed(2);
}
price.addEventListener('input', calc);
coupon.addEventListener('input', calc);
calc();
</script>
</body>
</html>
