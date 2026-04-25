<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../database/connect.php';
require_once '../auth/logic/check_auth.php';
require_once 'logic/validate_request.php';
require_once 'logic/request_process.php';
require_once 'logic/settings_process.php';

GoLogin();

if (isAdmin()) {
    header('Location: ../admin/index.php');
    exit();
}

$is_login = isLogin();
$is_admin = isAdmin();
$user_id  = $_SESSION['user_id'];

$user_name     = $_SESSION['user_name'];
$user_nickname = $_SESSION['user_nickname'];
$user_email    = $_SESSION['user_email'];

// Активный таб
$active_tab = isset($_GET['tab']) && $_GET['tab'] === 'settings' ? 'settings' : 'requests';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет – DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<header class="header">
    <div class="header_block">
        <div class="header_left">
            <a href="../guest/index.php">
                <img src="../../application/photo/LOGOdekko.png" alt="DEKKO" class="logo_img">
            </a>
            <nav class="nav_menu">
                <ul class="nav_spisok">
                    <li class="nav_li"><a href="../guest/index.php" class="button_nav">Главная</a></li>
                    <li class="nav_li"><a href="../guest/about.php" class="button_nav">О нас</a></li>
                    <li class="nav_li"><a href="../guest/gallery.php" class="button_nav">Галерея</a></li>
                    <li class="nav_li"><a href="../guest/services.php" class="button_nav">Услуги</a></li>
                    <li class="nav_li"><a href="../guest/contacts.php" class="button_nav">Контакты</a></li>
                </ul>
            </nav>
        </div>
        <div class="header_right">
            <a href="../user/profile.php" class="button_use">Личный кабинет</a>
            <a href="../auth/logout.php" class="button_nav">Выход</a>
        </div>
    </div>
</header>

<main>
    <section class="profile_section">
        <div class="profile_container">
            <h2 class="profile_title">Личный кабинет</h2>

            <!-- Верхний блок: информация + форма заявки -->
            <div class="profile_top_section">
                <?php include '../../components/forms/user/user_info_mini.php'; ?>

                <div class="create_request_block">
                    <h3>Создать заявку на мебель</h3>
                    <p>
                        Заполните форму ниже, чтобы заказать мебель. Укажите название проекта и подробно опишите,
                        какую мебель вы хотите: тип, размеры, материалы, цвет и другие пожелания.
                    </p>
                    <?php include '../../components/forms/user/form_for_profile.php'; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Нижний блок с табами -->
    <section class="requests_section" id="my_requests">
        <div class="requests_container">

            <!-- Переключатель табов -->
            <div class="user_tabs">
                <a href="?tab=requests"
                   class="user_tab <?= $active_tab === 'requests' ? 'user_tab_active' : '' ?>">
                    Мои заявки
                </a>
                <a href="?tab=settings"
                   class="user_tab <?= $active_tab === 'settings' ? 'user_tab_active' : '' ?>">
                    Настройки
                </a>
            </div>

            <!-- Контент таба -->
            <div class="user_tab_content">
                <?php if ($active_tab === 'requests'): ?>
                    <?php include '../../components/forms/user/user_requests_table.php'; ?>
                <?php else: ?>
                    <section class="profile_section" style="padding: 40px 0;">
                        <div class="profile_container">
                            <div class="profile_top_section" style="margin-bottom: 0;">
                                <div class="create_request_block">
                                    <h3>Смена пароля</h3>
                                    <p>
                                        Введите старый пароль и придумайте новый.
                                        Пароль должен содержать минимум 4 символа.
                                    </p>
                                    <?php include '../../components/forms/user/settings_form.php'; ?>
                                </div>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>
            </div>

        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>