<?php
// Veritabanı bağlantı ayarları (Localhost / XAMPP varsayılanları)
// Canlı sunucuya (InfinityFree) yüklerken bu bilgileri kendi hosting bilgilerinizle güncelleyin.
$db_host = 'sql201.infinityfree.com';
$db_name = 'if0_43704746_bite';
$db_user = 'if0_43704746';
$db_pass = 'IMAGE2027';
$db_charset = 'utf8mb4';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = null;
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Veritabanı henüz içe aktarılmadıysa sayfanın çökmesini önlemek için hatayı güvenli tutuyoruz
    $pdo = null;
}
?>
