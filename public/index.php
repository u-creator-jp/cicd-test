<?php
// ユーザー登録の簡単なWebページ（UIテストで操作される画面）

// Composerが作るクラスの自動読み込みを有効にする
// このファイルはpublicフォルダの中にあるので、「..」で1つ上の階層のvendorを指す
require __DIR__ . '/../vendor/autoload.php';

// UserRepositoryを短い名前で使えるように読み込む
use App\UserRepository;

// MySQLに接続する（結合テストと同じ接続先。学習用なので値は固定にしている）
$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=testdb;charset=utf8mb4',
    'root',
    'root',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$repository = new UserRepository($pdo);

// フォームが送信されたとき（POSTリクエスト）の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 入力された名前を取得し、前後の空白を取り除く（無ければ空文字にする）
    $name = trim($_POST['name'] ?? '');

    // 空でなければ、DBに登録する
    if ($name !== '') {
        $repository->add($name);
    }

    // 登録後はトップページに移動させる
    // これにより、ブラウザの再読み込みで二重に登録されるのを防げる
    header('Location: /');
    exit;
}

// 画面に表示するための情報を取得する
// 登録済みの名前を、登録順に全部取り出す
$names = $pdo->query('SELECT name FROM users ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
// 登録件数
$count = $repository->count();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ユーザー登録</title>
</head>
<body>
  <h1>ユーザー登録</h1>

  <!-- 名前の入力フォーム。「登録」ボタンを押すと、このページにPOSTで送信される -->
  <form method="post" action="/">
    <label>名前 <input type="text" name="name" id="name"></label>
    <button type="submit">登録</button>
  </form>

  <!-- 登録件数の表示。テストからは「#count」という目印で見つける -->
  <p>登録件数：<span id="count"><?= $count ?></span></p>

  <!-- 登録済みの名前の一覧。テストからは「#user-list」という目印で見つける -->
  <ul id="user-list">
    <?php foreach ($names as $userName): ?>
      <!-- htmlspecialcharsは、名前に含まれる「<」などを無害な文字に変換する（XSS対策） -->
      <li><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
