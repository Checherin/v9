<?php
// application/admin/dashboard.php - Админ-панель (главная)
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
    <title>Админ-панель - DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<?php include '../../components/admin_header.php'; ?>

<main>
    <section class="form_section">
        <div class="form_container" style="max-width: 1200px;">
            <h2 class="form_title">Панель администратора</h2>
            <p style="text-align: center; font-size: 18px; color: #666;">Добро пожаловать, <?php echo htmlentities($name); ?>!</p>
            
            <?php include 'logic/get_statistics.php'; ?>
            
            <div style="margin-top: 50px;">
                <h3 style="text-align: center; margin-bottom: 30px;">Быстрый доступ</h3>
                <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <a href="all_requests.php" class="admin_quick_link">
                        <div class="admin_link_card">
                            <h4>📋 Все заявки</h4>
                            <p>Просмотр и управление всеми заявками</p>
                        </div>
                    </a>
                    <a href="statistics.php" class="admin_quick_link">
                        <div class="admin_link_card">
                            <h4>📊 Статистика</h4>
                            <p>Подробная статистика системы</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>