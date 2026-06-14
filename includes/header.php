<?php
// Файл: includes/header.php
// Назначение: Общий шаблон шапки сайта

if (!isset($root)) {
    $root = '';
}
if (!isset($page_title)) {
    $page_title = 'Корочки.есть';
}

$current_page = basename($_SERVER['PHP_SELF']);

// Базовый URL проекта: /практика/, /korochki_project/ и т.д.
$script_path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if (substr($script_path, -6) === '/admin') {
    $script_path = dirname($script_path);
}
$asset_base = ($script_path === '/' || $script_path === '' || $script_path === '.') ? '/' : $script_path . '/';

$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['user_role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo $asset_base; ?>css/style.css">
</head>
<body class="<?php echo htmlspecialchars($body_class ?? ''); ?>">
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo $root; ?>index.php" class="logo">
                    <i class="bi bi-mortarboard-fill logo-icon"></i> Корочки.<span>есть</span>
                </a>
                <nav class="nav-menu">
                    <?php if ($is_logged_in): ?>
                    <a href="<?php echo $root; ?>index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-house-door-fill"></i> Главная
                    </a>
                    <a href="<?php echo $root; ?>my_applications.php" class="<?php echo $current_page === 'my_applications.php' ? 'active' : ''; ?>">
                        <i class="bi bi-journal-text"></i> Мои заявки
                    </a>
                    <a href="<?php echo $root; ?>new_application.php" class="<?php echo $current_page === 'new_application.php' ? 'active' : ''; ?>">
                        <i class="bi bi-pencil-square"></i> Новая заявка
                    </a>
                    <?php if ($user_role === 'admin'): ?>
                    <a href="<?php echo $root; ?>admin/dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Админ панель
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo $root; ?>logout.php">
                        <i class="bi bi-box-arrow-right"></i> Выход
                    </a>
                    <?php else: ?>
                    <a href="<?php echo $root; ?>index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-house-door-fill"></i> Главная
                    </a>
                    <a href="<?php echo $root; ?>login.php" class="<?php echo $current_page === 'login.php' ? 'active' : ''; ?>">
                        <i class="bi bi-door-open-fill"></i> Вход
                    </a>
                    <a href="<?php echo $root; ?>register.php" class="nav-cta <?php echo $current_page === 'register.php' ? 'active' : ''; ?>">
                        <i class="bi bi-person-plus-fill"></i> Регистрация
                    </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
