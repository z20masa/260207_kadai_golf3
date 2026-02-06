<?php
session_start();
require_once('funcs.php');
loginCheck();

// 1. GETで送信されたIDを取得
$id = $_GET['id'];

// 2. DB接続
$pdo = db_conn();

// 3. データ取得SQL作成
// 基本情報(T1)とホールスコア(T2)を結合して取得します
$sql = "SELECT T1.*, T2.hole_1, T2.hole_2, T2.hole_3, T2.hole_4, T2.hole_5, T2.hole_6, 
               T2.hole_7, T2.hole_8, T2.hole_9, T2.out_total,
               T2.hole_10, T2.hole_11, T2.hole_12, T2.hole_13, T2.hole_14, T2.hole_15, 
               T2.hole_16, T2.hole_17, T2.hole_18, T2.in_total
        FROM gs_db_kadai_ques04 AS T1
        LEFT JOIN r_score AS T2 ON T1.id = T2.round_id
        WHERE T1.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

// 4. データ表示
if ($status == false) {
    sql_error($stmt);
} else {
    $result = $stmt->fetch();
}

// もしデータが見つからない場合の処理（一応）
if (!$result) {
    exit('データが存在しません');
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⛳️ ラウンドデータ編集</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: sans-serif; margin: 0; padding-bottom: 50px; }
        .header { background: #2c3e50; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .back-link { color: white; text-decoration: none; font-size: 0.9rem; }
        .container { max-width: 900px; margin: 20px auto; padding: 0 15px; }
        .form-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        
        /* セクション分け */
        h3 { border-left: 5px solid #27ae60; padding-left: 10px; margin: 30px 0 15px; color: #2c3e50; }
        .basic-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        
        /* スコアカード風のグリッドレイアウト */
        .scorecard-grid { 
            display: grid; 
            grid-template-columns: repeat(9, 1fr); /* 9列並べる */
            gap: 10px; 
            background: #ecf0f1; 
            padding: 15px; 
            border-radius: 8px;
        }
        .hole-input { text-align: center; }
        .hole-input label { display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 5px; color: #7f8c8d; }
        .hole-input input { width: 100%; padding: 8px 0; text-align: center; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; font-size: 0.9rem; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { height: 80px; }
        
        .btn-submit { 
            width: 100%; padding: 15px; background: #27ae60; color: white; border: none; 
            border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 30px; 
        }
        
        /* スマホ対応：9列が厳しい場合は3〜5列にする */
        @media (max-width: 600px) {
            .scorecard-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-title">⛳️ ラウンドデータ編集</div>
    <a href="select.php" class="back-link"><i class="fas fa-arrow-left"></i> 一覧へ戻る</a>
</header>

<div class="container">
    <div class="form-card">
        <form method="POST" action="update.php">
            
            <h3><i class="fas fa-info-circle"></i> 基本情報</h3>
            <div class="basic-info">
                <div class="form-group">
                    <label for="day">プレー日</label>
                    <input type="date" id="day" name="day" value="<?= h($result['day']) ?>">
                </div>
                <div class="form-group">
                    <label for="place">ゴルフ場名</label>
                    <input type="text" id="place" name="place" value="<?= h($result['place']) ?>">
                </div>
                <div class="form-group">
                    <label for="weather">天気</label>
                    <select name="weather" id="weather">
                        <option value="晴れ" <?= $result['weather'] == '晴れ' ? 'selected' : '' ?>>☀️ 晴れ</option>
                        <option value="曇り" <?= $result['weather'] == '曇り' ? 'selected' : '' ?>>☁️ 曇り</option>
                        <option value="雨" <?= $result['weather'] == '雨' ? 'selected' : '' ?>>☔️ 雨</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="score" style="color:#e67e22;">トータルスコア</label>
                    <input type="number" id="score" name="score" value="<?= h($result['score']) ?>" style="border: 2px solid #e67e22;">
                </div>
            </div>

            <h3><i class="fas fa-th"></i> OUTコース (1-9)</h3>
            <div class="scorecard-grid">
                <?php for($i=1; $i<=9; $i++): ?>
                <div class="hole-input">
                    <label>#<?= $i ?></label>
                    <input type="number" name="hole_<?= $i ?>" value="<?= h($result['hole_'.$i]) ?>">
                </div>
                <?php endfor; ?>
            </div>

            <h3><i class="fas fa-th"></i> INコース (10-18)</h3>
            <div class="scorecard-grid">
                <?php for($i=10; $i<=18; $i++): ?>
                <div class="hole-input">
                    <label>#<?= $i ?></label>
                    <input type="number" name="hole_<?= $i ?>" value="<?= h($result['hole_'.$i]) ?>">
                </div>
                <?php endfor; ?>
            </div>

            <h3><i class="far fa-sticky-note"></i> メモ</h3>
            <textarea id="memo" name="memo"><?= h($result['memo']) ?></textarea>

            <input type="hidden" name="id" value="<?= h($result['id']) ?>">
            <button type="submit" class="btn-submit"><i class="fas fa-check"></i> 更新を保存する</button>
            
        </form>
    </div>
</div>

<script>
// 全てのホール入力（hole_1 〜 hole_18）を取得
const holeInputs = document.querySelectorAll('input[name^="hole_"]');
const totalScoreInput = document.getElementById('score');

// 合計を計算する関数
function calculateTotal() {
    let total = 0;
    holeInputs.forEach(input => {
        const val = parseInt(input.value) || 0; // 空欄なら0として扱う
        total += val;
    });
    // 合計スコアの入力欄に反映
    totalScoreInput.value = total;
}

// 各ホール入力欄に「入力されたら計算する」イベントを設定
holeInputs.forEach(input => {
    input.addEventListener('input', calculateTotal);
});
</script>



</body>
</html>