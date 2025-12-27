<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Підключаємо логіку обробки
require_once 'functions/logic.php';

// 2. Викликаємо функцію обробки запиту
$status = processFormRequest();

// 3. Якщо це AJAX запит - зупиняємо виконання
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    exit;
}

// 4. Підключаємо шапку
include 'header.php';
?>

<!-- Контейнер для AJAX повідомлень -->
<div id="ajaxResponse"></div>

<!-- Стандартне відображення (якщо не AJAX) -->
<?php if (!empty($status['successMessage'])): ?>
    <div class="success-box">
        <h2 style="color: #4CAF50;">✅ Відправлено!</h2>
        <p><?php echo $status['successMessage']; ?></p>
        <p>Час заповнення: <strong><?php echo $status['submissionTime']; ?></strong></p>
        <a href="index.php" style="color: white;">Заповнити ще одну анкету</a>
    </div>
<?php else: ?>
    <?php if (!empty($status['errors'])): ?>
        <div class="error-box">
            <?php foreach ($status['errors'] as $error): ?>
                <p>⚠️ <?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?php include 'form.php'; ?>
<?php endif; ?>

<?php
// Підключаємо підвал
include 'footer.php';
?>
<script>
    document.addEventListener('DomContentLoaded', function(){



    });



</script>