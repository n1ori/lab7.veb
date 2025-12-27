<?php
$dir = __DIR__ . '/sessions';
session_save_path($dir);
session_start();

if (!isset($_SESSION['admin_logged_in'])) exit;

require_once 'includes/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=answers_report.csv');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // Для кирилиці в Excel

// Заголовки стовпців
fputcsv($output, ['ID', 'Ім\'я', 'Email', 'Настрій', 'Емоції', 'Самореалізація', 'Задоволення', 'Перешкоди', 'Зміни', 'Дата']);

$stmt = $pdo->query("SELECT * FROM responses");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
exit;