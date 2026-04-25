<form action="" method="POST">
    <div class="form-group">
        <label for="name">Имя:</label>
        <input type="text" id="name" name="name" 
                value="<?= $old_name ?>" required>
        <?= $error_name ?>
    </div>
    <div class="form-group">
        <label for="nickname">Логин:</label>
        <input type="text" id="nickname" name="nickname" 
                value="<?= $old_nickname ?>" required>
        <?= $error_nickname ?>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" 
                value="<?= $old_email ?>" required>
        <?= $error_email ?>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password">
        <?= $error_password ?>
    </div>
    <div class="form-group">
        <label for="password_confirm">Подтвердите пароль:</label>
        <input type="password" id="password_confirm" name="password_confirm">
        <?= $error_password_confirm ?>
    </div>

    <?= $error_reg ?>

    <button type="submit" name="register">Зарегистрироваться</button>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</form>