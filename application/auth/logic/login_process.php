<?php
// application/auth/logic/login_process.php

$error_nickname = '';
$error_password = '';
$old_nickname   = '';

if (isset($_POST['login'])) {
    $nickname = trim($_POST['nickname']);
    $password = $_POST['password'];

    $old_nickname = htmlspecialchars($nickname);

    if (empty($nickname)) {
        $error_nickname = '<p class="error_inline">Введите логин</p>';
    }
    if (empty($password)) {
        $error_password = '<p class="error_inline">Введите пароль</p>';
    }

    if (!$error_nickname && !$error_password) {
        $dbh = $conn->prepare(
            "SELECT id, name, nickname, email, password, role 
                FROM users WHERE nickname = :nickname"
        );
        $dbh->execute(['nickname' => $nickname]);

        if ($dbh->rowCount() > 0) {
            $user = $dbh->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']       = $user['id'];
                $_SESSION['user_name']     = $user['name'];
                $_SESSION['user_nickname'] = $user['nickname'];
                $_SESSION['user_email']    = $user['email'];
                $_SESSION['role']          = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: ../../application/admin/index.php');
                } else {
                    header('Location: ../../application/user/profile.php');
                }
                exit();
            } else {
                // Ошибку показываем у поля пароля
                $error_password = '<p class="error_inline">Неверный пароль</p>';
            }
        } else {
            $error_nickname = '<p class="error_inline">Пользователь с таким логином не найден</p>';
        }
    }
}
?>