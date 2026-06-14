<?php
session_start();

$page_title = 'Регистрация - Корочки.есть';
$body_class = 'page-auth';
$errors = $_SESSION['registration_errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];

unset($_SESSION['registration_errors']);
unset($_SESSION['old_data']);

include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <i class="bi bi-person-vcard-fill"></i>
            <h1>Регистрация</h1>
            <p>Создайте аккаунт для доступа к курсам</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="register_handler.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="login">Логин</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" id="login" name="login" required
                           placeholder="Только латиница и цифры, не менее 6 символов"
                           value="<?php echo htmlspecialchars($old_data['login'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-shield-fill"></i>
                    <input type="password" class="form-control" id="password" name="password" required
                           placeholder="Минимум 8 символов">
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-shield-check"></i>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                           placeholder="Повторите пароль">
                </div>
            </div>

            <div class="form-group">
                <label for="full_name">ФИО</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-type"></i>
                    <input type="text" class="form-control" id="full_name" name="full_name" required
                           placeholder="Иванов Иван Иванович"
                           value="<?php echo htmlspecialchars($old_data['full_name'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Телефон</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-telephone-fill"></i>
                    <input type="tel" class="form-control" id="phone" name="phone" required
                           placeholder="8(999)123-45-67"
                           value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email" class="form-control" id="email" name="email" required
                           placeholder="example@mail.ru"
                           value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-auth-submit w-100">
                <i class="bi bi-check-circle-fill"></i> Зарегистрироваться
            </button>

            <p class="auth-footer-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
