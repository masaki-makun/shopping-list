<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $itemId = $data['id'];

    $_SESSION['shopping_list'] = array_filter($_SESSION['shopping_list'], function ($item) use ($itemId) {
        return $item['id'] != $itemId;
    });

    // 成功のレスポンスを返す
    echo json_encode(['status' => 'success']);
}