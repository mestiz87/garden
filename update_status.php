<?php
require_once 'config.php';
$pdo = getPDO();

// Проверяем параметры
if (isset($_GET['id']) && is_numeric($_GET['id']) && isset($_GET['status'])) {
    $plant_id = (int)$_GET['id'];
    $status = $_GET['status'];

    // Проверяем допустимые значения статуса
    $allowed_statuses = ['не полито', 'полито'];
    if (!in_array($status, $allowed_statuses)) {
        header('Location: index.php?error=invalid_status');
        exit;
    }

    try {
        if ($status == 'полито') {
            // При пометке "полито" обновляем дату последнего полива
            $sql = "UPDATE plants SET status = ?, last_watered = CURDATE() WHERE id = ?";
        } else {
            $sql = "UPDATE plants SET status = ? WHERE id = ?";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status, $plant_id]);

    } catch (PDOException $e) {
        error_log("Ошибка при обновлении статуса: " . $e->getMessage());
        header('Location: index.php?error=update_failed');
        exit;
    }
}

// Редирект обратно на главную страницу
header('Location: index.php');
exit;
?>