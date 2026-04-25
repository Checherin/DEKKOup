<form action="" method="POST">
    <div class="form-group">
        <label for="nickname">Логин:</label>
        <input type="text" id="nickname" name="nickname" 
                value="<?= $old_nickname ?>" required>
        <?= $error_nickname ?>
    </div>
    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" id="password" name="password" required>
        <?= $error_password ?>
    </div>

    <button type="submit" name="login">Войти</button>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <p class="chosacc">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</form>