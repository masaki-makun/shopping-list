<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $itemId = $data['id'];
    $isChecked = $data['checked'];

    foreach ($_SESSION['shopping_list'] as &$item) {
        if ($item['id'] == $itemId) {
            $item['checked'] = $isChecked;
            break;
        }
    }
    // 成功のレスポンスを返す
    echo json_encode(['status' => 'success']);
}