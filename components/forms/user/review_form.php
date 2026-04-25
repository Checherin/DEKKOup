<form action="" method="POST" class="review_form">
    <div class="review_form_group">
        <label for="author_name">Ваше имя:</label>
        <input type="text" id="author_name" name="author_name" maxlength="50"placeholder="Как вас представить"
        value="<?= $old_author_name ?: htmlspecialchars($_SESSION['user_name']) ?>"required>
        <?= $error_author_name ?>
    </div>
    <div class="review_form_group">
        <label for="review_text">Ваш отзыв:</label>
        <textarea id="review_text" name="review_text" rows="4" maxlength="500"placeholder="Расскажите о вашем опыте работы с DEKKO..."required><?= $old_review_text ?></textarea>
        <?= $error_review_text ?>
    </div>

    <button type="submit" name="create_review" class="review_submit_button">
        Отправить отзыв
    </button>

    <?php if (isset($_SESSION['review_success'])): ?>
        <div class="success"><?= $_SESSION['review_success']; unset($_SESSION['review_success']); ?></div>
    <?php endif; ?>
</form>