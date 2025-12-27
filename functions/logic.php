<?php
// functions/logic.php
require_once __DIR__ . '/../db.php'; // Підключаємо БД

date_default_timezone_set('Europe/Kiev');

// Оновлена функція збереження в MySQL
function saveSurveyData($data) {
    global $pdo; // Використовуємо підключення з db.php

    $sql = "INSERT INTO responses (name, email, mood, emotions, self_realization, pleasure, obstacles, changes, created_at) 
            VALUES (:name, :email, :q1, :q2_str, :q3, :q4, :q5, :q6, NOW())";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'  => $data['name'],
            ':email' => $data['email'],
            ':q1'    => $data['q1'],
            ':q2_str'=> $data['q2_str'],
            ':q3'    => $data['q3'],
            ':q4'    => $data['q4'],
            ':q5'    => $data['q5'],
            ':q6'    => $data['q6']
        ]);
        return true;
    } catch (PDOException $e) {
        // Для налагодження можна розкоментувати: echo $e->getMessage();
        return false;
    }
}

// Головна функція обробки (майже без змін, лише логіка виклику та сама)
function processFormRequest() {
    $result = [
        'submissionTime' => "", 
        'successMessage' => "",
        'errors' => []
    ];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($name)) $result['errors'][] = "Поле 'Ім'я' є обов'язковим.";
        if (empty($email)) $result['errors'][] = "Поле 'Email' є обов'язковим.";

        if (empty($result['errors'])) {
            // Збираємо дані
            $data = [];
            $data['name'] = $name;
            $data['email'] = $email;
            $data['q1'] = $_POST['q1'] ?? 'Не вказано';

            $q2_results = [];
            if (isset($_POST['q2']) && is_array($_POST['q2'])) {
                foreach ($_POST['q2'] as $emotion) {
                    $safeName = str_replace([' ', '/', '(', ')'], '_', $emotion);
                    $scaleKey = 'scale_' . $safeName;
                    $scaleVal = $_POST[$scaleKey] ?? 'не оцінено';
                    $q2_results[] = "$emotion ($scaleVal/5)";
                }
            }
            $data['q2_str'] = empty($q2_results) ? "Не обрано" : implode(", ", $q2_results);

            $data['q3'] = $_POST['q3'] ?? 'Не вказано';
            $data['q4'] = $_POST['q4'] ?? 'Не вказано';
            $data['q5'] = $_POST['q5'] ?? 'Не вказано';
            $data['q6'] = ($_POST['q6'] ?? '') === 'other' ? ("Інше: " . htmlspecialchars($_POST['q6_other'] ?? '')) : ($_POST['q6'] ?? 'Не вказано');

            // Збереження в БД
            if (saveSurveyData($data)) {
                $result['submissionTime'] = date("d.m.Y H:i:s");
                $result['successMessage'] = "Ваша анкета успішно збережена в базі даних!";
                
                // AJAX-відповідь
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    echo json_encode([
                        'success' => true,
                        'message' => $result['successMessage'],
                        'time' => $result['submissionTime']
                    ]);
                    exit;
                }
            } else {
                $result['errors'][] = "Помилка при збереженні в базу даних.";
                
                // AJAX-відповідь при помилці
                if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    echo json_encode([
                        'success' => false,
                        'errors' => $result['errors']
                    ]);
                    exit;
                }
            }
        } else {
            // AJAX-відповідь при помилках валідації
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode([
                    'success' => false,
                    'errors' => $result['errors']
                ]);
                exit;
            }
        }
    }
    return $result;
}
?>