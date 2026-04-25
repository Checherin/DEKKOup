<?php
// application/auth/logic/register_process.php
// Логика регистрации. Подключается в начале register.php,
// поэтому форма постит на саму себя — редиректа при ошибках нет.

$error_name             = '';
$error_nickname         = '';
$error_email            = '';
$error_password         = '';
$error_password_confirm = '';
$error_reg              = '';

// Сохраняем введённые значения, чтобы поля не очищались при ошибке
$old_name     = '';
$old_nickname = '';
$old_email    = '';

if (isset($_POST['register'])) {
    $name             = trim($_POST['name']);
    $nickname         = trim($_POST['nickname']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Запоминаем введённое для подстановки обратно в поля
    $old_name     = htmlspecialchars($name);
    $old_nickname = htmlspecialchars($nickname);
    $old_email    = htmlspecialchars($email);

    // Валидация
    if (empty($name) || mb_strlen($name) < 4) {
        $error_name = '<p class="error_inline">Имя должно содержать минимум 4 символа</p>';
    }
    if (empty($nickname) || mb_strlen($nickname) < 4) {
        $error_nickname = '<p class="error_inline">Логин должен содержать минимум 4 символа</p>';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_email = '<p class="error_inline">Некорректный email</p>';
    }
    if (empty($password) || mb_strlen($password) < 4) {
        $error_password = '<p class="error_inline">Пароль должен содержать минимум 4 символа</p>';
    }
    if ($password !== $password_confirm) {
        $error_password_confirm = '<p class="error_inline">Пароли не совпадают</p>';
    }

    // Если базовая валидация прошла — проверяем уникальность в БД
    if (!$error_name && !$error_nickname && !$error_email && !$error_password && !$error_password_confirm) {
        $dbh = $conn->prepare("SELECT id FROM users WHERE nickname = :nickname");
        $dbh->execute(['nickname' => $nickname]);
        if ($dbh->rowCount() > 0) {
            $error_nickname = '<p class="error_inline">Аккаунт с таким логином уже существует</p>';
        }

        $dbh = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $dbh->execute(['email' => $email]);
        if ($dbh->rowCount() > 0) {
            $error_email = '<p class="error_inline">Аккаунт с такой почтой уже существует</p>';
        }

        // Если всё чисто — создаём пользователя и редиректим
        if (!$error_nickname && !$error_email) {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            $dbh = $conn->prepare(
                "INSERT INTO users (name, nickname, email, password, role) 
                    VALUES (:name, :nickname, :email, :password, 'user')"
            );
            $dbh->execute([
                'name'     => $name,
                'nickname' => $nickname,
                'email'    => $email,
                'password' => $hashed_password
            ]);

            if ($dbh->rowCount() > 0) {
                $_SESSION['success'] = "Регистрация успешна! Войдите в систему";
                header('Location: login.php');
                exit();
            } else {
                $error_reg = '<p class="error_inline">Ошибка регистрации. Попробуйте ещё раз</p>';
            }
        }
    }
}
?>