<?php

// $conn = null;

// $host = 'localhost';
// $BD = 'cq758121_dekko';
// $user = 'cq758121_dekko';
// $password = '123qwerty';

// try {
//     $conn = new PDO("mysql:host=$host;dbname=$BD", $user, $password);
//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $error) {
//     echo 'Ошибка подключения! ' . $error->getMessage();
// }

$conn = null;

$BD = 'dekko_db';
$user = 'root';
$password = '';

try {
    $conn = new PDO('mysql:host=localhost;dbname=' . $BD, $user, $password);
} catch (PDOException $error) {
    echo 'Ошибка подключения! ' . $error->getMessage();
}
