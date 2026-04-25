<?php
// application/user/logic/review_process.php
// Подключается в guest/index.php, все зависимости уже там есть.

$error_author_name = '';
$error_review_text = '';
$old_author_name   = '';
$old_review_text   = '';

if (isset($_POST['create_review'])) {
    $user_id     = $_SESSION['user_id'];
    $author_name = trim($_POST['author_name']);
    $review_text = trim($_POST['review_text']);

    // Запоминаем введённое, чтобы поля не сбрасывались при ошибке
    $old_author_name = htmlspecialchars($author_name);
    $old_review_text = htmlspecialchars($review_text);

    // Валидация имени
    if (empty($author_name)) {
        $error_author_name = '<p class="error_inline">Введите имя</p>';
    } elseif (mb_strlen($author_name) < 2) {
        $error_author_name = '<p class="error_inline">Имя должно содержать минимум 2 символа</p>';
    } elseif (mb_strlen($author_name) > 50) {
        $error_author_name = '<p class="error_inline">Имя не должно превышать 50 символов</p>';
    }

    // Валидация текста отзыва
    if (empty($review_text)) {
        $error_review_text = '<p class="error_inline">Введите текст отзыва</p>';
    } elseif (mb_strlen($review_text) < 10) {
        $error_review_text = '<p class="error_inline">Отзыв должен содержать минимум 10 символов</p>';
    } elseif (mb_strlen($review_text) > 500) {
        $error_review_text = '<p class="error_inline">Отзыв не должен превышать 500 символов</p>';
    }

    // Если ошибок нет — сохраняем в БД
    if (!$error_author_name && !$error_review_text) {
        $dbh = $conn->prepare(
            "INSERT INTO reviews (user_id, author_name, review_text, status) 
                VALUES (:user_id, :author_name, :review_text, 'pending')"
        );
        $dbh->execute([
            'user_id'     => $user_id,
            'author_name' => $author_name,
            'review_text' => $review_text
        ]);

        if ($dbh->rowCount() > 0) {
            $_SESSION['review_success'] = "Отзыв отправлен на проверку. Спасибо!";
            header('Location: ../guest/index.php#review-section');
            exit();
        } else {
            $error_review_text = '<p class="error_inline">Ошибка при отправке. Попробуйте ещё раз</p>';
        }
    }
}
?>