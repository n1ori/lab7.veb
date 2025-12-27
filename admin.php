<?php
$dir = __DIR__ . '/sessions';
session_save_path($dir);
session_start();

// 1. Захист сторінки логіном та паролем
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once 'db.php'; // Підключення до БД

// 2. Реалізація видалення коментарів
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM responses WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit;
}

// Отримуємо всі відповіді з бази
$stmt = $pdo->query("SELECT * FROM responses ORDER BY created_at DESC");
$responses = $stmt->fetchAll();

include 'header.php';
?>

<div class="form-container" style="max-width: 100%; overflow-x: auto;">
    <h1>Адміністрування анкети</h1>
    
    <div style="margin-bottom: 20px;">
        <a href="export.php" style="background: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">📥 Експорт у CSV</a>
        <a href="logout.php" style="margin-left: 15px; color: #ccc;">Вийти</a>
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse; color: white; border-color: #444;">
        <thead>
            <tr style="background: rgba(255,255,255,0.1);">
                <th style="padding: 10px;">ID</th>
                <th>Ім'я</th>
                <th>Настрій</th>
                <th>Емоції та шкала</th>
                <th>Самореалізація</th>
                <th>Дата</th>
                <th>Дія</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($responses as $row): ?>
            <tr>
                <td style="padding: 10px; text-align: center;"><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['mood']) ?></td>
                <td style="font-size: 0.85em;"><?= htmlspecialchars($row['emotions']) ?></td>
                <td><?= htmlspecialchars($row['self_realization']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td style="text-align: center;">
                    <a href="admin.php?delete=<?= $row['id'] ?>" 
                       onclick="return confirm('Видалити цей запис?')" 
                       style="color: #ff4444; text-decoration: none;">❌ Видалити</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>