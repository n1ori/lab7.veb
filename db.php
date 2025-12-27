<?php
$host = 'localhost';
$db   = 'axainrbo_survey_db';
$user = 'axainrbo_n1ori';      // Зазвичай 'root' на локальному сервері
$pass = 'Aa0686068949';          // Зазвичай пустий пароль на OpenServer/XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Помилка підключення до БД: " . $e->getMessage());
}
?>