<?php
session_start();

if (!isset($_SESSION['shopping_list'])) {
    $_SESSION['shopping_list'] = [
        ['id' => 1, 'name' => '牛乳', 'checked' => false],
        ['id' => 2, 'name' => '卵', 'checked' => true],
        ['id' => 3, 'name' => 'パン', 'checked' => false],
    ];
}