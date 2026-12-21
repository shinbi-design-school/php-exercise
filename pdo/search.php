<?php

declare(strict_types=1);

require __DIR__ . '/db.php';

$keyword = trim((string) ($_GET['keyword'] ?? ''));
$stmt = $pdo->prepare('SELECT id, name, age, email FROM users WHERE name LIKE :keyword ORDER BY id');
$stmt->execute([':keyword' => '%' . $keyword . '%']);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ユーザー検索</title>
</head>
<body>
  <h1>ユーザー検索</h1>
  <form method="get">
    <label>名前 <input type="text" name="keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"></label>
    <button type="submit">検索</button>
  </form>
  <ul>
    <?php foreach ($users as $user): ?>
    <li><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string) $user['age'], ENT_QUOTES, 'UTF-8') ?>歳)</li>
    <?php endforeach; ?>
  </ul>
  <p><a href="list.php">一覧へ戻る</a></p>
</body>
</html>

