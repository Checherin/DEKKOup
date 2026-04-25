<?php
// application/admin/logic/edit_reviews.php

// Одобряем
if (isset($_GET['review_accept'])) {
    $dbh = $conn->prepare("UPDATE reviews SET status = 'accepted' WHERE id = :id");
    $dbh->execute(['id' => (int)$_GET['review_accept']]);
}

// Отклоняем
if (isset($_GET['review_reject'])) {
    $dbh = $conn->prepare("UPDATE reviews SET status = 'rejected' WHERE id = :id");
    $dbh->execute(['id' => (int)$_GET['review_reject']]);
}

// Удаляем
if (isset($_GET['review_delete'])) {
    $dbh = $conn->prepare("DELETE FROM reviews WHERE id = :id");
    $dbh->execute(['id' => (int)$_GET['review_delete']]);
}
?>