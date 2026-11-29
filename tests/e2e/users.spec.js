// ブラウザ操作のテスト（UI/E2Eテスト）

// Playwrightのテスト用の関数を読み込む
//   test   ：テストを1つ定義する関数
//   expect ：「こうなっているはず」と確認する関数
const { test, expect } = require('@playwright/test');

// テストを1つ定義する
// 第1引数はテストの名前、第2引数はテストの中身（処理）
// pageは、Playwrightが用意してくれる「操作用のブラウザの画面」
test('名前を登録すると、一覧と件数に反映される', async ({ page }) => {
  // 1. トップページを開く（playwright.config.jsのbaseURLが基準になる）
  await page.goto('/');

  // 2. 登録件数の表示（id="count"の部分）が「0」であることを確認する
  //    DBは毎回空で起動するので、最初は必ず0件のはず
  await expect(page.locator('#count')).toHaveText('0');

  // 3. 名前の入力欄（id="name"）に「suzuki」と入力する
  await page.fill('#name', 'suzuki');

  // 4. 「登録」ボタン（type="submit"のボタン）をクリックする
  await page.click('button[type="submit"]');

  // 5. 一覧（id="user-list"の中のli）が、「suzuki」だけになっていることを確認する
  await expect(page.locator('#user-list li')).toHaveText(['suzuki']);

  // 6. 登録件数の表示が「1」になっていることを確認する
  await expect(page.locator('#count')).toHaveText('2');
});
