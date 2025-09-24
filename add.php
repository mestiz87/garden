<?php
require_once 'config.php';
$pdo = getPDO();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $watering_schedule = trim($_POST['watering_schedule'] ?? '');
    $last_watered = !empty($_POST['last_watered']) ? $_POST['last_watered'] : null;

    if (empty($title)) {
        $error = 'Название растения обязательно для заполнения';
    } else {
        try {
            $sql = "INSERT INTO plants (title, description, status, watering_schedule, last_watered) VALUES (?, ?, 'не полито', ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $watering_schedule, $last_watered]);

            $success = 'Растение успешно добавлено!';
            // Очищаем поля формы
            $_POST = [];
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении растения: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить растение</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-seedling me-2"></i>Садовая коллекция</a>
        <a href="index.php" class="btn btn-outline-light"><i class="fas fa-arrow-left me-1"></i>Назад</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus text-success me-2"></i>Добавить растение</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo safe($error); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo safe($success); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Название *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo safe($_POST['title'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo safe($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="watering_schedule" class="form-label">График полива</label>
                            <input type="text" class="form-control" id="watering_schedule" name="watering_schedule"
                                   value="<?php echo safe($_POST['watering_schedule'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="last_watered" class="form-label">Дата последнего полива</label>
                            <input type="date" class="form-control" id="last_watered" name="last_watered"
                                   value="<?php echo safe($_POST['last_watered'] ?? ''); ?>">
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php" class="btn btn-secondary me-md-2">Отмена</a>
                            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Сохранить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>