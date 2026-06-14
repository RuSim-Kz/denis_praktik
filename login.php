<?php
session_start();

$page_title = 'Вход - Корочки.есть';
$body_class = 'page-auth';
$success = $_SESSION['registration_success'] ?? '';
$error = $_SESSION['login_error'] ?? '';
$old_login = $_SESSION['old_login'] ?? '';

unset($_SESSION['registration_success']);
unset($_SESSION['login_error']);
unset($_SESSION['old_login']);

include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card auth-card--narrow">
        <div class="auth-card-header">
            <i class="bi bi-fingerprint"></i>
            <h1>Вход в систему</h1>
            <p>Введите логин и пароль</p>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login_handler.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="login">Логин</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-at"></i>
                    <input type="text" class="form-control" id="login" name="login" required
                           placeholder="Введите ваш логин"
                           value="<?php echo htmlspecialchars($old_login); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-shield-lock-fill"></i>
                    <input type="password" class="form-control" id="password" name="password" required
                           placeholder="Введите ваш пароль">
                </div>
            </div>

            <button type="submit" class="btn btn-auth-submit w-100">
                <i class="bi bi-box-arrow-in-right"></i> Войти
            </button>

            <p class="auth-footer-link">Еще не зарегистрированы? <a href="register.php">Создать аккаунт</a></p>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
