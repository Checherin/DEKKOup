<?php
// application/user/logic/settings_process.php

$error_old_password     = '';
$error_new_password     = '';
$error_password_confirm = '';
$settings_success       = '';

if (isset($_POST['change_password'])) {
    $user_id         = $_SESSION['user_id'];
    $old_password    = $_POST['old_password'];
    $new_password    = $_POST['new_password'];
    $password_confirm = $_POST['password_confirm'];

    // Валидация
    if (empty($old_password)) {
        $error_old_password = '<p class="error_inline">Введите старый пароль</p>';
    }
    if (empty($new_password)) {
        $error_new_password = '<p class="error_inline">Введите новый пароль</p>';
    } elseif (mb_strlen($new_password) < 4) {
        $error_new_password = '<p class="error_inline">Пароль должен содержать минимум 4 символа</p>';
    }
    if ($new_password !== $password_confirm) {
        $error_password_confirm = '<p class="error_inline">Пароли не совпадают</p>';
    }

    if (!$error_old_password && !$error_new_password && !$error_password_confirm) {
        // Получаем текущий пароль из БД
        $dbh = $conn->prepare("SELECT password FROM users WHERE id = :id");
        $dbh->execute(['id' => $user_id]);
        $user = $dbh->fetch(PDO::FETCH_ASSOC);

        // Проверяем старый пароль
        if (!password_verify($old_password, $user['password'])) {
            $error_old_password = '<p class="error_inline">Неверный старый пароль</p>';
        } else {
            // Сохраняем новый пароль
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 12]);
            $dbh = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
            $dbh->execute([
                'password' => $hashed_password,
                'id'       => $user_id
            ]);

            if ($dbh->rowCount() > 0) {
                $settings_success = "Пароль успешно изменён";
            } else {
                $error_old_password = '<p class="error_inline">Ошибка при смене пароля. Попробуйте ещё раз</p>';
            }
        }
    }
}
?>