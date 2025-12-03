<?php
// application/admin/statistics.php - Страница статистики
session_start();
require_once '../connect.php';

// Проверка авторизации и прав админа
if ((!isset($_SESSION['user_id']) && !isset($_COOKIE['user_id'])) || 
    (!isset($_SESSION['is_admin']) && !isset($_COOKIE['is_admin'])) ||
    ((isset($_SESSION['is_admin']) && $_SESSION['is_admin'] != 1) && 
     (isset($_COOKIE['is_admin']) && $_COOKIE['is_admin'] != 1))) {
    header("Location: ../guest/login.php");
    exit;
}

// Используем SESSION как приоритет
$name = isset($_SESSION['name']) ? $_SESSION['name'] : $_COOKIE['name'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика - DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<?php include '../../components/admin_header.php'; ?>

<main>
    <section class="form_section">
        <div class="form_container" style="max-width: 1200px;">
            <h2 class="form_title">Статистика системы</h2>
            
            <?php include 'logic/get_statistics.php'; ?>
            
            <div style="margin-top: 50px;">
                <h3 style="text-align: center; margin-bottom: 30px;">Детальная статистика</h3>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px;">
                    <?php
                    // Одобренные заявки
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE status = 2");
                    $stmt->execute([]);
                    $approved_requests = $stmt->fetch()['total'];
                    
                    // Отклоненные заявки
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM requests WHERE status = 3");
                    $stmt->execute([]);
                    $rejected_requests = $stmt->fetch()['total'];
                    ?>
                    
                    <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; text-align: center;">
                        <h3 style="margin-bottom: 10px; color: #2e7d32;">Одобренные заявки</h3>
                        <p style="font-size: 32px; font-weight: bold; color: #2e7d32;"><?php echo $approved_requests; ?></p>
                    </div>
                    
                    <div style="background: #ffebee; padding: 20px; border-radius: 10px; text-align: center;">
                        <h3 style="margin-bottom: 10px; color: #c62828;">Отклоненные заявки</h3>
                        <p style="font-size: 32px; font-weight: bold; color: #c62828;"><?php echo $rejected_requests; ?></p>
                    </div>
                </div>
                
                <div style="margin-top: 40px; text-align: center;">
                    <a href="dashboard.php" class="button" style="display: inline-block; padding: 12px 30px;">Вернуться на главную</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>