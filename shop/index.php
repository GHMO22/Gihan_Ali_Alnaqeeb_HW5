<?php
require 'config.php';

// تحويل المستخدم حسب حالته
if (empty($_SESSION['user'])) {
    header('Location: login.php');
} elseif ($_SESSION['user']['role'] === 'admin') {
    header('Location: dashboard.php');
} else {
    header('Location: shop.php');
}
exit;
