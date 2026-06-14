<?php
session_start();

$page_title = 'Главная - Корочки.есть';
$body_class = 'page-home';

include 'includes/header.php';
?>

<div id="main-slider" class="slider-container slider-hero">
    <div class="slider">
        <div class="slide active">
            <img src="<?php echo $asset_base; ?>images/slide1.jpg" alt="Курсы программирования" onerror="this.classList.add('slide-img-hidden')">
            <div class="slide-content">
                <span class="slide-tag">IT &amp; Tech</span>
                <h3>Программирование с нуля</h3>
                <p>Освойте востребованные языки программирования</p>
            </div>
        </div>
        <div class="slide">
            <img src="<?php echo $asset_base; ?>images/slide2.jpg" alt="Дизайн и верстка" onerror="this.classList.add('slide-img-hidden')">
            <div class="slide-content">
                <span class="slide-tag">Design</span>
                <h3>Веб-дизайн и разработка</h3>
                <p>Создавайте современные сайты и приложения</p>
            </div>
        </div>
        <div class="slide">
            <img src="<?php echo $asset_base; ?>images/slide3.jpg" alt="Английский для IT" onerror="this.classList.add('slide-img-hidden')">
            <div class="slide-content">
                <span class="slide-tag">Languages</span>
                <h3>Английский для IT</h3>
                <p>Специализированные курсы английского языка</p>
            </div>
        </div>
        <div class="slide">
            <img src="<?php echo $asset_base; ?>images/slide4.jpg" alt="Бизнес-аналитика" onerror="this.classList.add('slide-img-hidden')">
            <div class="slide-content">
                <span class="slide-tag">Business</span>
                <h3>Бизнес-аналитика</h3>
                <p>Анализ данных и принятие решений</p>
            </div>
        </div>
    </div>

    <div class="slider-ui">
        <div class="slider-counter">
            <span class="slider-counter-current">01</span>
            <span class="slider-counter-sep">/</span>
            <span class="slider-counter-total">04</span>
        </div>
        <div class="slider-dots"></div>
    </div>

    <div class="slider-progress">
        <div class="slider-progress-bar"></div>
    </div>

    <button type="button" class="slider-btn prev" aria-label="Предыдущий слайд">
        <i class="bi bi-chevron-left"></i>
    </button>
    <button type="button" class="slider-btn next" aria-label="Следующий слайд">
        <i class="bi bi-chevron-right"></i>
    </button>
</div>

<section class="features-section">
    <div class="section-heading">
        <span class="section-label">Почему мы</span>
        <h2 class="section-title">Преимущества платформы</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card feature-card--1">
                <div class="feature-icon"><i class="bi bi-stack"></i></div>
                <h5>Актуальные курсы</h5>
                <p>Программы разработаны с учетом требований современного рынка труда</p>
                <span class="feature-link">Подробнее <i class="bi bi-chevron-right"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card feature-card--2">
                <div class="feature-icon"><i class="bi bi-calendar2-week"></i></div>
                <h5>Гибкий график</h5>
                <p>Обучайтесь в удобное время, совмещая с работой или учебой</p>
                <span class="feature-link">Подробнее <i class="bi bi-chevron-right"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card feature-card--3">
                <div class="feature-icon"><i class="bi bi-award-fill"></i></div>
                <h5>Сертификаты</h5>
                <p>Получите официальный сертификат о прохождении курса</p>
                <span class="feature-link">Подробнее <i class="bi bi-chevron-right"></i></span>
            </div>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="about-card">
        <div class="about-card-glow"></div>
        <h3>О платформе «Корочки.есть»</h3>
        <p>
            Добро пожаловать на образовательную платформу дополнительного профессионального
            образования «Корочки.есть»! Мы предлагаем широкий выбор курсов для повышения
            квалификации и освоения новых профессий.
        </p>
        <div class="about-actions">
            <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-cta">
                <i class="bi bi-rocket-takeoff-fill"></i> Начать обучение
            </a>
            <a href="login.php" class="btn btn-outline-light-custom">
                <i class="bi bi-box-arrow-in-right"></i> Войти в систему
            </a>
            <?php else: ?>
            <a href="new_application.php" class="btn btn-cta">
                <i class="bi bi-send-fill"></i> Подать заявку на курс
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<script src="<?php echo $asset_base; ?>js/slider.js"></script>
<?php include 'includes/footer.php'; ?>
