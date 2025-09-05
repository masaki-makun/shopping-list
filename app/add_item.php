<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['item_name']))) {
    $newItem = [
        'id' => time(), // ユニークなIDとしてタイムスタンプを使用
        'name' => trim($_POST['item_name']),
        'checked' => false,
    ];

    $_SESSION['shopping_list'][] = $newItem;
}

header('Location: ../index.php');
exit();