<?php
require_once 'config.php';
$pdo = getPDO();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$plant_id = (int)$_GET['id'];
$error = '';

// Получаем данные растения
try {
    $stmt = $pdo->prepare("SELECT * FROM plants WHERE id = ?");
    $stmt->execute([$plant_id]);
    $plant = $stmt->fetch();
} catch (PDOException $e) {
    $error = "Ошибка при загрузке растения: " . $e->getMessage();
}

if (!$plant) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $watering_schedule = trim($_POST['watering_schedule'] ?? '');
    $last_watered = !empty($_POST['last_watered']) ? $_POST['last_watered'] : null;

    if (empty($title)) {
        $error = 'Название растения обязательно для заполнения';
    } else {
        try {
            $sql = "UPDATE plants SET title = ?, description = ?, watering_schedule = ?, last_watered = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $watering_schedule, $last_watered, $plant_id]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении растения: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать растение</title>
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
                    <h4 class="mb-0"><i class="fas fa-edit text-success me-2"></i>Редактировать растение</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo safe($error); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Название *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo safe($plant['title']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo safe($plant['description']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="watering_schedule" class="form-label">График полива</label>
                            <input type="text" class="form-control" id="watering_schedule" name="watering_schedule"
                                   value="<?php echo safe($plant['watering_schedule']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="last_watered" class="form-label">Дата последнего полива</label>
                            <input type="date" class="form-control" id="last_watered" name="last_watered"
                                   value="<?php echo safe($plant['last_watered']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Статус</label>
                            <div><span class="badge <?php echo $plant['status'] == 'полито' ? 'bg-success' : 'bg-warning'; ?>"><?php echo safe($plant['status']); ?></span></div>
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