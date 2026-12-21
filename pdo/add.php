<?php

declare(strict_types=1);

require __DIR__ . '/db.php';

$errors = [];
$name = trim((string) ($_POST['name'] ?? ''));
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
$email = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '') {
        $errors[] = '名前を入力してください。';
    }
    if ($age === false || $age < 0 || $age > 150) {
        $errors[] = '年齢は 0〜150 の整数で入力してください。';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = '正しいメールアドレスを入力してください。';
    }

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, age, email) VALUES (:name, :age, :email)'
        );
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':age', $age, PDO::PARAM_INT);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: list.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ユーザー登録</title>
</head>
<body>
  <h1>ユーザー登録</h1>
  <?php if ($errors !== []): ?>
  <ul>
    <?php foreach ($errors as $error): ?>
    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
  <form method="post">
    <p><label>名前 <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required></label></p>
    <p><label>年齢 <input type="number" name="age" min="0" max="150" value="<?= $age === false || $age === null ? '' : htmlspecialchars((string) $age, ENT_QUOTES, 'UTF-8') ?>" required></label></p>
    <p><label>メール <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required></label></p>
    <button type="submit">登録</button>
  </form>
  <p><a href="list.php">一覧へ戻る</a></p>
</body>
</html>

