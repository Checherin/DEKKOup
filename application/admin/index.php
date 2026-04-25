<?php
require_once '../auth/logic/check_auth.php';
require_once '../../database/connect.php';
require_once 'logic/edit_requests.php';
require_once 'logic/edit_reviews.php'; // добавляем

FuckYouGuest();

$is_login = isLogin();
$is_admin = isAdmin();

// Определяем активный таб из GET-параметра, по умолчанию — заявки
$active_tab = isset($_GET['tab']) && $_GET['tab'] === 'reviews' ? 'reviews' : 'requests';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ–панель – DEKKO</title>
    <link rel="icon" type="image/png" href="../../application/photo/LOGOdekko.png">
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<header class="header">
    <div class="header_block">
        <div class="header_left">
            <a href="../guest/index.php">
                <img src="../../application/photo/logodekko2.png" alt="DEKKO" class="logo_img">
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
            <a href="../admin/index.php" class="button_use">Админ-панель</a>
            <a href="../auth/logout.php" class="button_nav">Выход</a>
        </div>
    </div>
</header>

<main>
    <section class="admin_section">
        <div class="admin_container">

            <!-- Переключатель табов -->
            <div class="admin_tabs">
                <a href="?tab=requests" class="admin_tab <?= $active_tab === 'requests' ? 'admin_tab_active' : '' ?>">
                    Менеджер заявок
                </a>
                <a href="?tab=reviews" class="admin_tab <?= $active_tab === 'reviews' ? 'admin_tab_active' : '' ?>">
                    Менеджер отзывов
                </a>
            </div>

            <!-- Контент таба -->
            <div class="admin_tab_content">
                <?php if ($active_tab === 'requests'): ?>
                    <?php include '../../components/forms/admin/admin_requests_table.php'; ?>
                <?php else: ?>
                    <?php include '../../components/forms/admin/admin_reviews_table.php'; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>