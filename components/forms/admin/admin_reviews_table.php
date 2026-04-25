<?php
// components/forms/admin/admin_reviews_table.php

$dbh = $conn->prepare("SELECT reviews.*, users.nickname as user_nickname FROM reviews JOIN users ON reviews.user_id = users.id ORDER BY reviews.created_at DESC"
);
$dbh->execute();

if ($dbh->rowCount() > 0) {
    $reviews = $dbh->fetchAll(PDO::FETCH_ASSOC);

    echo '<br>';
    echo '<h1 class="flex">Таблица отзывов</h1>';
    echo '<div class="flex">';
    echo '<table>';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Имя в отзыве</th>
                <th>Текст отзыва</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действия</th>
                <th>Удалить</th>
            </tr>
        </thead>';

    foreach ($reviews as $rev) {
        echo '<tr>';
        echo '<td>' . htmlentities($rev['id']) . '</td>';
        echo '<td>' . htmlentities($rev['user_nickname']) . '</td>';
        echo '<td>' . htmlentities($rev['author_name']) . '</td>';
        echo '<td>' . htmlentities(mb_substr($rev['review_text'], 0, 100)) . '</td>';
        echo '<td>' . date('d.m.Y H:i', strtotime($rev['created_at'])) . '</td>';

        // Статус
        if ($rev['status'] == 'pending') {
            echo '<td style="background:rgb(238, 255, 0)">На рассмотрении</td>';
        } elseif ($rev['status'] == 'accepted') {
            echo '<td style="background:rgb(78, 248, 90)">Одобрено</td>';
        } elseif ($rev['status'] == 'rejected') {
            echo '<td style="background:rgb(252, 120, 120)">Отклонено</td>';
        } else {
            echo '<td>Неизвестно</td>';
        }

        echo '<td>
            <div class="button-container">
                <a style="text-decoration:none" href="?tab=reviews&review_accept=' . $rev['id'] . '">
                    <button class="gbutton-container">Одобрить</button>
                </a>
                <a style="text-decoration:none" href="?tab=reviews&review_reject=' . $rev['id'] . '">
                    <button class="rbutton-container">Отклонить</button>
                </a>
            </div>
        </td>';

        echo '<td>
            <a style="text-decoration:none" href="?tab=reviews&review_delete=' . $rev['id'] . '" onclick="return confirm(\'Подтверди удаление отзыва\')">
                <button class="dbutton-container">Удалить</button>
            </a>
        </td>';

        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
    echo '<br>';
} else {
    echo '<br>';
    echo '<p style="text-align:center;">Отзывов пока нет.</p>';
}
?>