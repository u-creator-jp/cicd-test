# cicd-test

## テストの実行について

このリポジトリでは、GitHub Actionsで次のテストが自動実行されます。

| 種類 | ワークフロー | 内容 |
|---|---|---|
| 単体テスト | Unit test | PHPUnitで、計算処理（Calculator）を確認する |
| 結合テスト | Integration test | MySQLを起動して、ユーザー登録処理（UserRepository）を確認する |
| UI/E2Eテスト | E2E test | ブラウザを自動操作して、ユーザー登録画面を確認する |
