<?php require_once 'data/shopping_data.php'; ?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>買い物リスト</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

    <div class="container">
        <h1>買い物リスト 📝</h1>

        <form id="add-form" action="app/add_item.php" method="post">
            <input type="text" name="item_name" placeholder="新しい商品を追加" required>
            <button type="submit">追加</button>
        </form>

        <ul id="shopping-list">
            <?php if (!empty($_SESSION['shopping_list'])): ?>
            <?php foreach ($_SESSION['shopping_list'] as $item): ?>
            <li class="<?= $item['checked'] ? 'checked' : '' ?>" data-id="<?= $item['id'] ?>">
                <input type="checkbox" class="check-item" <?= $item['checked'] ? 'checked' : '' ?>>
                <span><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <button class="delete-btn">削除</button>
            </li>
            <?php endforeach; ?>
            <?php else: ?>
            <p>リストに商品がありません｡</p>
            <?php endif; ?>
        </ul>
    </div>

    <script src="public/js/script.js"></script>
</body>

</html>