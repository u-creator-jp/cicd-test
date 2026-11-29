<?php
// 上の行は「ここからPHPのコード」という開始の宣言

// 「Calculator」「TestCase」を、短い名前で使えるように読み込む
use App\Calculator;                       // テストされる側（src/Calculator.php）
use PHPUnit\Framework\TestCase;           // PHPUnitのテストの土台となるクラス

// テストクラス。TestCaseを引き継ぐ（extends）ことで、PHPUnitのテスト機能が使える
// phpunit.xmlの「tests/Unit」フォルダにあるので、「unit」グループとして実行される
class CalculatorTest extends TestCase
{
    // テスト1：税率を省略したとき（10%）に、正しい税込価格が返るか
    // 「test」で始まる名前の関数が、PHPUnitによって自動的にテストとして実行される
    public function testAddTaxDefault(): void
    {
        // Calculatorを作る（new）
        $calculator = new Calculator();

        // assertSame(期待する値, 実際の値)：2つが同じかを確認する
        // 1000円 + 税10% = 1100円 になるはず
        // 違っていたら、ここでテストが失敗する
        $this->assertSame(1100, $calculator->addTax(1000));
    }

    // テスト2：税率を指定したとき（8%）に、正しい税込価格が返るか
    public function testAddTaxWithRate(): void
    {
        $calculator = new Calculator();

        // 1000円 + 税8% = 1080円 になるはず
        $this->assertSame(1080, $calculator->addTax(1000, 8));
    }
}
