<?php
setcookie('admin_auth', '', time() - 3600, '/'); // Видаляємо куку
header('Location: login.php');
exit;