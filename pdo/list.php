<?php

declare(strict_types=1);

require __DIR__ . '/db.php';

$stmt = $pdo->prepare('SELECT id, name, age, email FROM users ORDER BY id');
$stmt->execute();
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ユーザー一覧</title>
</head>
<body>
  <h1>ユーザー一覧</h1>
  <p><a href="add.php">ユーザーを登録する</a> / <a href="search.php">検索する</a></p>
  <table border="1">
    <thead>
      <tr><th>ID</th><th>名前</th><th>年齢</th><th>メールアドレス</th><th>操作</th></tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
      <tr>
        <td><?= htmlspecialchars((string) $user['id'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) $user['age'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
          <form method="post" action="delete.php">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $user['id'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">削除</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>

