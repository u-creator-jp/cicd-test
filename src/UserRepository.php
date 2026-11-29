<?php
// 上の行は「ここからPHPのコード」という開始の宣言

// 名前空間は「App」（composer.jsonの設定で、src/フォルダと対応している）
namespace App;

// PHP標準のDB接続クラス「PDO」を、短い名前で使えるように読み込む
use PDO;

// usersテーブルを操作するクラス
class UserRepository
{
    // コンストラクタ（このクラスを作るときに最初に呼ばれる関数）
    // 「private PDO $pdo」と書くと、受け取ったDB接続を自分用に保存してくれる
    // DB接続を外から渡す形にしておくと、テスト用のDBにも本番のDBにも使える
    public function __construct(private PDO $pdo)
    {
    }

    // ユーザーを1件登録して、振られたIDを返す
    public function add(string $name): int
    {
        // SQLの準備。「:name」は、後から値を入れる場所（プレースホルダー）
        // 値を直接SQLに埋め込まないことで、SQLインジェクション（不正なSQLの注入）を防げる
        $stmt = $this->pdo->prepare('INSERT INTO users (name) VALUES (:name)');

        // 「:name」の場所に、実際の名前を入れて実行する
        $stmt->execute([':name' => $name]);

        // 直前に登録した行のIDを取得して返す（AUTO_INCREMENTで自動採番された値）
        return (int) $this->pdo->lastInsertId();
    }

    // ユーザーの総数を返す
    public function count(): int
    {
        // COUNT(*)は行数を数えるSQL。fetchColumn()で、結果の最初の1列目だけ取り出す
        return (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    // IDから名前を探す。見つからなければnullを返す
    // 戻り値の「?string」は、「文字列」または「null」という意味
    public function findName(int $id): ?string
    {
        $stmt = $this->pdo->prepare('SELECT name FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);

        // 結果の1列目（name）を取り出す。該当する行が無いと、falseが返ってくる
        $name = $stmt->fetchColumn();

        // falseなら「見つからなかった」ということなのでnullを返す。あれば名前を返す
        return $name === false ? null : $name;
    }
}
