<form action="" method="POST" class="settings_form">
    <div class="form_group">
        <label for="old_password">Старый пароль:</label>
        <input
            type="password"
            id="old_password"
            name="old_password"
            placeholder="Введите старый пароль"
            required>
        <?= $error_old_password ?>
    </div>
    <div class="form_group">
        <label for="new_password">Новый пароль:</label>
        <input
            type="password"
            id="new_password"
            name="new_password"
            placeholder="Минимум 4 символа"
            required>
        <?= $error_new_password ?>
    </div>
    <div class="form_group">
        <label for="password_confirm">Подтвердите новый пароль:</label>
        <input
            type="password"
            id="password_confirm"
            name="password_confirm"
            placeholder="Повторите новый пароль"
            required>
        <?= $error_password_confirm ?>
    </div>

    <?php if ($settings_success): ?>
        <div class="success"><?= $settings_success ?></div>
    <?php endif; ?>

    <button type="submit" name="change_password" class="form_submit_button">
        Сохранить новый пароль
    </button>
</form>