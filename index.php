<?php
// PHPタグの前に改行やスペースがないか絶対確認！
session_start(['cookie_lifetime' => 0]); 
require_once('funcs.php');
loginCheck();

$user_name = $_SESSION['name'];

?>



<?php
session_start();
require_once('funcs.php');

// ログインチェック
loginCheck();

// セッションからユーザー名を取得
$user_name = $_SESSION['name'];
?>

<?php
session_start();
require_once('funcs.php');

// ログインチェック
loginCheck();

// セッションからユーザー名を取得
$user_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⛳️ スコア新規登録</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: sans-serif; margin: 0; padding-bottom: 50px; }
        .header { background: #2c3e50; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .container { max-width: 900px; margin: 20px auto; padding: 0 15px; }
        .form-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        
        h3 { border-left: 5px solid #27ae60; padding-left: 10px; margin: 30px 0 15px; color: #2c3e50; }
        .basic-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        
        .scorecard-grid { 
            display: grid; 
            grid-template-columns: repeat(9, 1fr); 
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
        
        @media (max-width: 600px) {
            .scorecard-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>

<header class="header">
    <div>
        <strong>⛳️ ゴルフスコア管理</strong>
        <a href="index.php" style="border-bottom: 2px solid #27ae60; padding-bottom: 3px;"><i class="fas fa-plus"></i> 登録</a>
        <a href="select.php" style="opacity: 0.8;"><i class="fas fa-list"></i> 一覧</a>
    </div>
    <div>
        <span style="font-size: 0.9rem;">ようこそ <?= h($user_name) ?> さん</span>
        <a href="logout.php" onclick="return confirm('ログアウトしますか？')"><i class="fas fa-sign-out-alt"></i> ログアウト</a>
    </div>
</header>

<div class="container">
    <div class="form-card">
        <form method="POST" action="insert.php">
            
            <h3><i class="fas fa-info-circle"></i> 基本情報</h3>
            <div class="basic-info">
                <div class="form-group">
                    <label for="day">プレー日</label>
                    <input type="date" id="day" name="day" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label for="place">ゴルフ場名</label>
                    <input type="text" id="place" name="place" placeholder="コース名を入力">
                </div>
                <div class="form-group">
                    <label for="weather">天気</label>
                    <select name="weather" id="weather">
                        <option value="晴れ">☀️ 晴れ</option>
                        <option value="曇り">☁️ 曇り</option>
                        <option value="雨">☔️ 雨</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="score" style="color:#e67e22;">トータルスコア</label>
                    <input type="number" id="score" name="score" placeholder="0" style="border: 2px solid #e67e22;" required>
                </div>
            </div>

            <h3><i class="fas fa-th"></i> OUTコース (1-9)</h3>
            <div class="scorecard-grid">
                <?php for($i=1; $i<=9; $i++): ?>
                <div class="hole-input">
                    <label>#<?= $i ?></label>
                    <input type="number" name="hole_<?= $i ?>" value="0">
                </div>
                <?php endfor; ?>
            </div>

            <h3><i class="fas fa-th"></i> INコース (10-18)</h3>
            <div class="scorecard-grid">
                <?php for($i=10; $i<=18; $i++): ?>
                <div class="hole-input">
                    <label>#<?= $i ?></label>
                    <input type="number" name="hole_<?= $i ?>" value="0">
                </div>
                <?php endfor; ?>
            </div>

            <h3><i class="far fa-sticky-note"></i> メモ</h3>
            <textarea id="memo" name="memo" placeholder="今日の感想や反省点"></textarea>

            <button type="submit" class="btn-submit"><i class="fas fa-plus"></i> スコアを登録する</button>
            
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