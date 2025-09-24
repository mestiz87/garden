<?php
require_once 'config.php';
$pdo = getPDO();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $plant_id = (int)$_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM plants WHERE id = ?");
        $stmt->execute([$plant_id]);
    } catch (PDOException $e) {
        // Логируем ошибку, но все равно делаем редирект
        error_log("Ошибка при удалении растения: " . $e->getMessage());
    }
}

header('Location: index.php');
exit;
?><?php
