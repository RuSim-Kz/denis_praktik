<?php
// Файл: test_connection.php
// Назначение: Проверка подключения к БД и вывод данных из таблицы users

require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест подключения к БД</title>
    <link rel="stylesheet" href="../css/test_connection.css">
</head>
<body class="db-test-page">
    <div class="db-test-wrap">

        <header class="db-test-header">
            <h1 class="db-test-header__title">Тест подключения к базе данных <span>«Корочки.есть»</span></h1>
            <div class="db-test-header__badge">PostgreSQL · dev</div>
        </header>

<?php
if (!$db_conn) {
    echo '<div class="db-alert db-alert--error">';
    echo '<div class="db-alert__icon">✕</div>';
    echo '<div><strong>Ошибка</strong>Подключение к базе данных отсутствует.</div>';
    echo '</div>';
} else {
    echo '<div class="db-alert db-alert--success">';
    echo '<div class="db-alert__icon">✓</div>';
    echo '<div><strong>Успех</strong>Подключение к базе данных установлено.</div>';
    echo '</div>';

    $query = 'SELECT id, login, full_name, phone, email, role, created_at FROM users ORDER BY id';
    $result = pg_query($db_conn, $query);

    if (!$result) {
        echo '<div class="db-alert db-alert--error">';
        echo '<div class="db-alert__icon">✕</div>';
        echo '<div><strong>Ошибка запроса</strong>' . htmlspecialchars(pg_last_error($db_conn)) . '</div>';
        echo '</div>';
    } else {
        $rows_count = pg_num_rows($result);

        echo '<div class="db-grid">';
        echo '<div class="db-stat-card">';
        echo '<div class="db-stat-card__label">Пользователей</div>';
        echo '<div class="db-stat-card__value">' . htmlspecialchars($rows_count) . '</div>';
        echo '</div>';

        $query_app = 'SELECT COUNT(*) as count FROM applications';
        $result_app = pg_query($db_conn, $query_app);
        $app_count = pg_fetch_assoc($result_app)['count'];
        pg_free_result($result_app);

        echo '<div class="db-stat-card">';
        echo '<div class="db-stat-card__label">Заявок</div>';
        echo '<div class="db-stat-card__value">' . htmlspecialchars($app_count) . '</div>';
        echo '</div>';

        $query_pm_count = 'SELECT COUNT(*) as count FROM payment_methods';
        $result_pm_count = pg_query($db_conn, $query_pm_count);
        $pm_count = pg_fetch_assoc($result_pm_count)['count'];
        pg_free_result($result_pm_count);

        echo '<div class="db-stat-card">';
        echo '<div class="db-stat-card__label">Способов оплаты</div>';
        echo '<div class="db-stat-card__value">' . htmlspecialchars($pm_count) . '</div>';
        echo '</div>';
        echo '</div>';

        echo '<section class="db-section">';
        echo '<div class="db-section__head">';
        echo '<div class="db-section__head-icon">👤</div>';
        echo '<h2>Таблица users</h2>';
        echo '</div>';
        echo '<div class="db-section__body">';

        if ($rows_count > 0) {
            echo '<div class="db-table-wrap">';
            echo '<table class="db-table">';
            echo '<thead><tr>';
            echo '<th>ID</th><th>Логин</th><th>ФИО</th><th>Телефон</th><th>Email</th><th>Роль</th><th>Дата регистрации</th>';
            echo '</tr></thead><tbody>';

            while ($row = pg_fetch_assoc($result)) {
                $role_class = $row['role'] === 'admin' ? ' db-role--admin' : '';
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                echo '<td>' . htmlspecialchars($row['login']) . '</td>';
                echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo '<td><span class="db-role' . $role_class . '">' . htmlspecialchars($row['role']) . '</span></td>';
                echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</div>';
        } else {
            echo '<div class="db-empty">В таблице users нет данных.</div>';
        }

        echo '</div></section>';
        pg_free_result($result);
    }

    echo '<section class="db-section">';
    echo '<div class="db-section__head">';
    echo '<div class="db-section__head-icon">💳</div>';
    echo '<h2>Способы оплаты</h2>';
    echo '</div>';
    echo '<div class="db-section__body">';

    $query_pm = 'SELECT * FROM payment_methods';
    $result_pm = pg_query($db_conn, $query_pm);

    if ($result_pm && pg_num_rows($result_pm) > 0) {
        echo '<ul class="db-payment-list">';

        while ($row = pg_fetch_assoc($result_pm)) {
            echo '<li class="db-payment-item">';
            echo '<span class="db-payment-item__id">' . htmlspecialchars($row['id']) . '</span>';
            echo '<span class="db-payment-item__name">' . htmlspecialchars($row['name']) . '</span>';
            echo '</li>';
        }

        echo '</ul>';
        pg_free_result($result_pm);
    } else {
        echo '<div class="db-empty">Способы оплаты не найдены.</div>';
    }

    echo '</div></section>';

    pg_close($db_conn);
}
?>

        <div class="db-conn-info">
            <div class="db-conn-info__head">Параметры подключения</div>
            <div class="db-conn-info__grid">
                <div class="db-conn-info__item">
                    <div class="db-conn-info__label">Хост</div>
                    <div class="db-conn-info__value"><?php echo htmlspecialchars($host); ?></div>
                </div>
                <div class="db-conn-info__item">
                    <div class="db-conn-info__label">Порт</div>
                    <div class="db-conn-info__value"><?php echo htmlspecialchars($port); ?></div>
                </div>
                <div class="db-conn-info__item">
                    <div class="db-conn-info__label">База данных</div>
                    <div class="db-conn-info__value"><?php echo htmlspecialchars($dbname); ?></div>
                </div>
                <div class="db-conn-info__item">
                    <div class="db-conn-info__label">Пользователь</div>
                    <div class="db-conn-info__value"><?php echo htmlspecialchars($user); ?></div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
