<?php
// 上の行は「ここからPHPのコード」という開始の宣言

// 使うクラスを、短い名前で読み込む
use App\UserRepository;                   // テストされる側（src/UserRepository.php）
use PHPUnit\Framework\TestCase;           // PHPUnitのテストの土台となるクラス

// 結合テスト：UserRepositoryを、本物のMySQLにつないで確認する
// phpunit.xmlの「tests/Integration」フォルダに置くので、「integration」グループとして実行される
class UserRepositoryTest extends TestCase
{
    // テスト全体で使う変数（DB接続と、テスト対象のクラス）
    private PDO $pdo;
    private UserRepository $repository;

    // setUpは、各テストの実行前に毎回自動で呼ばれる準備用の関数
    protected function setUp(): void
    {
        // MySQLに接続する
        // 接続先はワークフローで起動するMySQL（127.0.0.1の3306番ポート）
        // DB名は「testdb」、ユーザーは「root」、パスワードは「root」
        // ERRMODE_EXCEPTIONは、SQLでエラーが起きたら例外（エラー）として止める設定
        $this->pdo = new PDO(
            'mysql:host=127.0.0.1;port=3306;dbname=testdb;charset=utf8mb4',
            'root',
            'root',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // usersテーブルの中身を全部消して、毎回空の状態から始める
        // これで、前のテストのデータが次のテストに影響しない
        $this->pdo->exec('TRUNCATE TABLE users');

        // テスト対象のクラスを作る（DB接続を渡す）
        $this->repository = new UserRepository($this->pdo);
    }

    // テスト1：2人登録したら、件数が2になるか
    public function testAddAndCount(): void
    {
        $this->repository->add('suzuki');
        $this->repository->add('tanaka');

        // 期待する値は2。setUpで空にしているので、前のデータは混ざらない
        $this->assertSame(2, $this->repository->count());
    }

    // テスト2：登録した名前を、IDで取り出せるか
    public function testFindName(): void
    {
        // 登録して、振られたIDを受け取る
        $id = $this->repository->add('suzuki');

        // そのIDで探すと、登録した名前が返ってくるはず
        $this->assertSame('suzuki', $this->repository->findName($id));
    }

    // テスト3：存在しないIDで探すと、nullが返るか
    public function testFindNameNotFound(): void
    {
        // 空のテーブルに対して999番を探しても、見つからないのでnullのはず
        $this->assertNull($this->repository->findName(999));
    }
}
