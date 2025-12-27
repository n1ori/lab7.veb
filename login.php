<?php
// 1. Вказуємо шлях до нашої папки СТРОГО до session_start()
$dir = __DIR__ . '/sessions';
if (!is_dir($dir)) mkdir($dir, 0777, true);
session_save_path($dir); 
session_start(); 

if (isset($_POST['login_btn'])) {
    $admin_user = 'admin'; 
    $admin_pass = '12345'; 

    $input_user = trim($_POST['username'] ?? '');
    $input_pass = trim($_POST['password'] ?? '');

    if ($input_user === $admin_user && $input_pass === $admin_pass) {
        $_SESSION['admin_logged_in'] = true; 
        header('Location: admin.php');
        exit;
    } else {
        $error = "Невірний логін або пароль!";
    }
}
include 'header.php'; // Використовуємо вашу шапку
?>

<div class="form-container" style="max-width: 400px; margin: 100px auto;">
    <h2 style="text-align: center;">Вхід адміністратора</h2>
    <?php if(isset($error)) echo "<p style='color: #ff4444; text-align: center;'>$error</p>"; ?>
    <form method="POST">
        <p><input type="text" name="username" placeholder="Логін" required></p>
        <p><input type="password" name="password" placeholder="Пароль" required></p>
        <button type="submit" name="login_btn">Увійти</button>
    </form>
</div>

<?php include 'footer.php'; // Використовуємо ваш підвал ?>