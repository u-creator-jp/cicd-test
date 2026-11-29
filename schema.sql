-- 結合テスト用のテーブル定義
-- CIでは毎回まっさらなDBが起動するので、実行のたびにこのファイルでテーブルを作る

-- usersテーブル（ユーザー一覧）を作る
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,  -- ID：自動で1,2,3...と振られる主キー
  name VARCHAR(100) NOT NULL          -- 名前：100文字まで、空(NULL)は不可
) DEFAULT CHARSET=utf8mb4;            -- 日本語も入る文字コード
