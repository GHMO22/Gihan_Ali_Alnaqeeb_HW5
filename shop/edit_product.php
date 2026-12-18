<?php
require 'config.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$st = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$st->execute([$id]);
$product = $st->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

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
        $remaining = $price - $coupon;
        $image = $product['image'];

        // إذا اختار المستخدم صورة جديدة نستبدل القديمة
        $newImage = save_image($_FILES['image'] ?? []);
        if ($newImage) {
            delete_image($image);
            $image = $newImage;
        }

        $up = $pdo->prepare(
            "UPDATE products SET name=?, price=?, coupon=?, remaining=?, image=? WHERE id=?"
        );
        $up->execute([$name, $price, $coupon, $remaining, $image, $id]);

        // تحديث البيانات يظهر في واجهة المنتجات
        header('Location: products.php?msg=updated');
        exit;
    }
    // عند وجود خطأ نعيد عرض القيم المُدخلة
    $product['name']   = $name;
    $product['price']  = $price;
    $product['coupon'] = $coupon;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل منتج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h2>واجهة تعديل المنتجات</h2>
        <?php if ($error): ?><div class="msg-err"><?= e($error) ?></div><?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">

            <label>اسم المنتج</label>
            <input type="text" name="name" value="<?= e($product['name']) ?>" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" id="price" value="<?= e($product['price']) ?>" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" id="coupon" value="<?= e($product['coupon']) ?>" required>

            <label>المبلغ المتبقي</label>
            <input type="number" id="remaining" readonly>

            <label>صورة المنتج</label>
            <?php if ($product['image']): ?>
                <img src="uploads/<?= e($product['image']) ?>" alt="" style="width:90px;height:90px;object-fit:cover;border-radius:8px;display:block;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">

            <button class="btn" type="submit">تحديث</button>
            <a class="btn btn-gray" href="products.php">رجوع</a>
        </form>
    </div>
</div>

<script>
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
