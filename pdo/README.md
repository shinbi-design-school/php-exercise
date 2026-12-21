# PHP から PDO でデータベースを操作する

Google Docs の教材「20261221_PHP」に対応した、PDO の実行サンプルです。

## 必要なもの

- PHP 8.0 以上
- MySQL 8.0 以上
- `pdo_mysql` 拡張
- `pdo_sqlite` 拡張（`bindValue` / `bindParam` の自動テスト用）

## セットアップ

```bash
mysql -u root -p < schema.sql
php -S localhost:8000
```

必要に応じて接続情報を環境変数で変更できます。

```bash
DB_HOST=127.0.0.1 \
DB_PORT=3306 \
DB_NAME=exercise \
DB_USER=root \
DB_PASSWORD=password \
php -S localhost:8000
```

ブラウザで次のページを開いて動作を確認します。

- `http://localhost:8000/connect_test.php`: 接続確認
- `http://localhost:8000/list.php`: 一覧
- `http://localhost:8000/search.php`: 名前の部分一致検索
- `http://localhost:8000/add.php`: 登録
- `http://localhost:8000/bind_demo.php`: `bindValue` と `bindParam` の違い

## `bindValue` と `bindParam` の違い

PDO に `setValue` / `setParam` というメソッドはありません。正式なメソッド名は `bindValue` / `bindParam` です。

| メソッド | 渡すもの | SQL に使われる値 | 向いている場面 |
| --- | --- | --- | --- |
| `bindValue()` | 値 | 呼び出した時点の値 | リテラル、計算結果、その後変更しない値 |
| `bindParam()` | 変数への参照 | `execute()` 時点の変数の値 | 同じ文を、変数を変えながら繰り返し実行するとき |

通常の CRUD では、短く書ける `execute([...])` が分かりやすい選択です。値の型を `PDO::PARAM_INT` のように明示したい場合や、変数を変えながら同じ文を繰り返す場合に `bindValue()` / `bindParam()` を使います。

## テスト

```bash
php tests/BindValueBindParamTest.php
```

テストは外部データベースを必要とせず、SQLite のインメモリデータベースで動作します。

`db.php` は教材どおり MySQL を既定値にしています。自動テストや一時的な動作確認では、`DB_DSN=sqlite:/path/to/test.sqlite` のように DSN 全体を差し替えることもできます。

