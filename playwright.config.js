// Playwrightの設定ファイル

// Playwrightの設定用の関数（defineConfig）を読み込む
const { defineConfig } = require('@playwright/test');

// 設定を書き出す（この内容をPlaywrightが読み込む）
module.exports = defineConfig({
  // テストファイルの置き場所
  testDir: './tests/e2e',

  // テストの失敗時に、自動で再実行しない（0回）
  // 再実行を許すと、一度失敗したテストが2回目で通り、問題に気づけなくなることがある
  retries: 0,

  // 1つずつ順番にテストを実行する
  // 同じDBを使うので、同時に動かすとデータが混ざってしまうため
  workers: 1,

  // テスト結果のレポートの形式
  reporter: [
    // 画面にテスト名と結果を一覧で表示する
    ['list'],
    // 詳細なHTMLレポートを作る（open: 'never'は、終わっても自動でブラウザを開かない）
    ['html', { open: 'never' }],
  ],

  // ブラウザ操作の共通設定
  use: {
    // テストの中で「/」とだけ書いたとき、どのURLを開くかの基準
    baseURL: 'http://127.0.0.1:8000',
    // テストが失敗したときだけ、そのときの画面のスクリーンショットを保存する
    screenshot: 'only-on-failure',
  },

  // テストを始める前に、Webサーバーを起動する設定
  webServer: {
    // 起動するコマンド：PHP標準のWebサーバーを、8000番ポートで起動する
    // 「-t public」は、publicフォルダを公開フォルダとして使うという意味
    command: 'php -S 127.0.0.1:8000 -t public',
    // このURLにアクセスできるようになるまで、テストの開始を待つ
    url: 'http://127.0.0.1:8000',
    // すでに同じサーバーが動いていても使い回さず、必ず新しく起動する
    reuseExistingServer: false,
  },
});
