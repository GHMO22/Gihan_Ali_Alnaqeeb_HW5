<?php
require 'config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $st = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $st->execute([$id]);
    $product = $st->fetch();

    if ($product) {
        delete_image($product['image']);
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    }
}

header('Location: products.php?msg=deleted');
exit;
