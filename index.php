<?php
require_once 'config.php';
$pdo = getPDO();

// Получаем все растения
try {
    $stmt = $pdo->query("SELECT * FROM plants ORDER BY created_at DESC");
    $plants = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Ошибка при загрузке растений: " . $e->getMessage();
    $plants = [];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учёт растений в саду</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .plant-card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .plant-card:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
        .info-item { display: flex; align-items: center; margin-bottom: 8px; font-size: 0.9rem; }
        .info-item i { width: 20px; margin-right: 10px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-seedling me-2"></i>Садовая коллекция</a>
        <a href="add.php" class="btn btn-outline-light"><i class="fas fa-plus me-1"></i>Добавить растение</a>
    </div>
</nav>

<div class="container mt-4">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo safe($error); ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-leaf text-success me-2"></i>Мои растения</h1>
        <span class="badge bg-success fs-6">Всего: <?php echo count($plants); ?></span>
    </div>

    <?php if (empty($plants)): ?>
        <div class="text-center py-5">
            <i class="fas fa-seedling fa-5x text-muted mb-3"></i>
            <h3 class="text-muted">Пока нет растений</h3>
            <a href="add.php" class="btn btn-success btn-lg"><i class="fas fa-plus me-2"></i>Добавить растение</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($plants as $plant): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card plant-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="badge <?php echo $plant['status'] == 'полито' ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo safe($plant['status']); ?>
                                </span>
                            <small class="text-muted"><?php echo date('d.m.Y', strtotime($plant['created_at'])); ?></small>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo safe($plant['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo safe($plant['description']); ?></p>
                            <div class="plant-info">
                                <div class="info-item">
                                    <i class="fas fa-calendar-day text-success"></i>
                                    <span>График полива: <?php echo safe($plant['watering_schedule']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-tint text-primary"></i>
                                    <span>Последний полив: <?php echo $plant['last_watered'] ? date('d.m.Y', strtotime($plant['last_watered'])) : 'еще не поливали'; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="btn-group w-100">
                                <?php if ($plant['status'] == 'не полито'): ?>
                                    <a href="update_status.php?id=<?php echo $plant['id']; ?>&status=полито" class="btn btn-success btn-sm">
                                        <i class="fas fa-tint me-1"></i>Полить
                                    </a>
                                <?php else: ?>
                                    <a href="update_status.php?id=<?php echo $plant['id']; ?>&status=не полито" class="btn btn-warning btn-sm">
                                        <i class="fas fa-undo me-1"></i>Отметить
                                    </a>
                                <?php endif; ?>
                                <a href="edit.php?id=<?php echo $plant['id']; ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $plant['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить растение?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container text-center">
        <p>&copy; 2024 Система учёта растений в саду. Вариант 20</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>