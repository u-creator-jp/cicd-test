<?php
// 上の行は「ここからPHPのコード」という開始の宣言

// このクラスの名前空間（所属グループ）を「App」にする
// composer.jsonの「"App\\": "src/"」と対応していて、
// 「App\Calculator」は src/Calculator.php にある、とComposerが分かる
namespace App;

// 計算用のクラス（処理をまとめる入れ物）
class Calculator
{
    // 税込価格を計算する関数
    //   $price       ：税抜価格（整数）
    //   $ratePercent ：税率（%）。省略すると10になる
    //   戻り値        ：税込価格（整数）
    public function addTax(int $price, int $ratePercent = 10): int
    {
        // 例：1000円、税率10% → 1000 × 110 ÷ 100 = 1100
        // intdivは「割り算の結果を整数で返す」関数（小数点以下は切り捨て）
        // 小数（1.1倍など）を使うと誤差が出ることがあるため、整数だけで計算している
        return intdiv($price * (100 + $ratePercent), 100);
    }
}
