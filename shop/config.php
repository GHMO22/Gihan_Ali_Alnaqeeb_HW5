<?php
// ===== إعدادات الاتصال بقاعدة البيانات (غيّرها إذا لزم) =====
$DB_HOST = 'localhost';
$DB_NAME = 'shop_db';
$DB_USER = 'root';
$DB_PASS = '';          // في XAMPP كلمة سر root تكون فارغة غالباً

session_start();

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('فشل الاتصال بقاعدة البيانات: ' . $e->getMessage());
}

// إنشاء حساب مدير افتراضي إذا لم يوجد أي مستخدم
if ($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0) {
    $st = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $st->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
}

// ===== دوال مساعدة =====

// حماية النصوص عند عرضها في HTML
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// يجب أن يكون المستخدم مسجلاً للدخول
function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

// يجب أن يكون المستخدم admin، وإلا يُحوَّل لواجهة المنتجات
function require_admin() {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') {
        header('Location: shop.php');
        exit;
    }
}

// رفع صورة المنتج: يرجع اسم الملف الجديد أو null إذا لم تُرفع صورة
function save_image($file) {
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        return null;
    }
    if (!is_dir(__DIR__ . '/uploads')) {
        mkdir(__DIR__ . '/uploads', 0777, true);
    }
    $name = uniqid('p_', true) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name);
    return $name;
}

// حذف ملف صورة قديم
function delete_image($name) {
    if ($name && is_file(__DIR__ . '/uploads/' . $name)) {
        unlink(__DIR__ . '/uploads/' . $name);
    }
}
