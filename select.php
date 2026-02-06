<?php

session_start();
require_once('funcs.php');
loginCheck();


// 2. DB接続は関数化 ローカル、本番環境の切り替えはfncs.phpで
$pdo = db_conn();

// //DB接続（⭐️ローカル）
// try {
//     $pdo = new PDO('mysql:dbname=gs_db_kadai_04;charset=utf8;host=localhost', 'root', '');
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     exit('DBConnectError:' . $e->getMessage());
// }

// //⭐️本番環境
// try {
//     $pdo = new PDO('mysql:dbname=' . $db_name . ';host=' . $db_host . ';charset=utf8', $db_id, $db_pw);
//     } catch (PDOException $e) {
//         exit('DBConnectError' . $e->getMessage());
// }


//２．データ取得SQL作成

// 1. セッションからログイン情報を取得
$user_name = $_SESSION['name'];
$kanri_flg = $_SESSION['kanri_flg'];


// --- select.php 40行目付近 ---

// 2．データ取得SQL作成

if ($kanri_flg == 1) {
    // 管理者の場合：全件取得（WHERE句から name = :name を削除）
    $sql = "SELECT 
                T1.*, 
                T2.hole_1, T2.hole_2, T2.hole_3, T2.hole_4, T2.hole_5, T2.hole_6, 
                T2.hole_7, T2.hole_8, T2.hole_9, T2.out_total,
                T2.hole_10, T2.hole_11, T2.hole_12, T2.hole_13, T2.hole_14, T2.hole_15, 
                T2.hole_16, T2.hole_17, T2.hole_18,T2.out_total, T2.in_total
            FROM gs_db_kadai_ques04 AS T1
            LEFT JOIN r_score AS T2 ON T1.id = T2.round_id
            WHERE T1.score > 0
            ORDER BY T1.day DESC";
    $stmt = $pdo->prepare($sql);
    // 管理者は bindValue 不要
} else {
    // 一般ユーザーの場合：自分のデータのみ（WHERE句に name = :name を保持）
    $sql = "SELECT 
                T1.*, 
                T2.hole_1, T2.hole_2, T2.hole_3, T2.hole_4, T2.hole_5, T2.hole_6, 
                T2.hole_7, T2.hole_8, T2.hole_9, T2.out_total,
                T2.hole_10, T2.hole_11, T2.hole_12, T2.hole_13, T2.hole_14, T2.hole_15, 
                T2.hole_16, T2.hole_17, T2.hole_18
            FROM gs_db_kadai_ques04 AS T1
            LEFT JOIN r_score AS T2 ON T1.id = T2.round_id
            WHERE T1.name = :name AND T1.score > 0
            ORDER BY T1.day DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':name', $user_name, PDO::PARAM_STR);
}

$status = $stmt->execute();

// 4. 一般ユーザー専用：ベスト・平均スコアとグラフ用データの集計
$best_score = '--';
$avg_score  = '--';
$json_labels = '[]';
$json_data   = '[]';

if ($kanri_flg == 0) {
    // 統計データ取得
    $stmt_stats = $pdo->prepare("SELECT MIN(score) as best, AVG(score) as avg FROM gs_db_kadai_ques04 WHERE name = :name AND score > 0");
    $stmt_stats->bindValue(':name', $user_name, PDO::PARAM_STR);
    $stmt_stats->execute();
    $stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
    if($stats['best']){
        $best_score = $stats['best'];
        $avg_score  = round($stats['avg'], 1);
    }

// グラフ用データ取得（過去6回分を古い順に表示）
    $stmt_chart = $pdo->prepare("SELECT day, score FROM gs_db_kadai_ques04 WHERE name = :name AND score > 0 ORDER BY day ASC LIMIT 6");
    
    $stmt_chart->bindValue(':name', $user_name, PDO::PARAM_STR);
    $stmt_chart->execute();
    $labels = [];
    $scores = [];
    while ($row = $stmt_chart->fetch(PDO::FETCH_ASSOC)) {
        $labels[] = date('m/d', strtotime($row['day']));
        $scores[] = $row['score'];
    }
    $json_labels = json_encode($labels);
    $json_data   = json_encode($scores);
}



//３．データ表示
$view = "";
if ($status == false) {
    $error = $stmt->errorInfo();
    exit("ErrorQuery:" . $error[2]);
} else {
    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $view .= '<tr>';
        
        // 日付（詳細へのリンク）
        $view .= '<td>';
        $view .= '<a href="detail.php?id=' . h($result['id']) . '" class="edit-btn">';
        $view .= h($result['day']);
        $view .= '</a>';
        $view .= '</td>';

        // ★追記：管理者の場合のみ名前の列を表示
        if ($_SESSION['kanri_flg'] == 1) {
            $view .= '<td style="font-weight:bold;">' . h($result['name']) . '</td>';
        }

        // 各項目
        $view .= '<td>' . h($result['place']) . '</td>';
        $view .= '<td>' . h($result['weather']) . '</td>';
        $view .= '<td class="score-cell">';
        $view .= '<strong style="font-size: 1.1rem;">' . h($result['score']) . '</strong>';
        // if(!empty($result['out_total']) || !empty($result['in_total'])){
        //     $view .= ' <small style="color: #7f8c8d; display: block; font-size: 0.7rem;">(' . h($result['out_total']) . ' / ' . h($result['in_total']) . ')</small>';
        // }
        // $view .= '</td>';

        if (isset($result['out_total']) && isset($result['in_total'])) {
            $view .= ' <small style="color: #7f8c8d; display: block; font-size: 0.7rem;">';
            $view .= '(' . h($result['out_total']) . ' / ' . h($result['in_total']) . ')';
            $view .= '</small>';
        }

        $view .= '</td>';








        
        $view .= '<td>' . mb_strimwidth(h($result['memo']), 0, 40, "...") . '</td>'; 

        $view .= '<td class="action-cell">';

         if ($_SESSION['kanri_flg'] == 1 || $result['name'] == $_SESSION['name']) {
            $view .= '<a href="delete.php?id=' . h($result['id']) . '" 
                        class="delete-btn" 
                        style="color: #e74c3c; text-decoration: none; font-size: 0.8rem;" 
                        onclick="return confirm(\'本当に削除しますか？\')">';
            $view .= '<i class="fas fa-trash-alt"></i> 削除';
            $view .= '</a>';
        } else {
            // 他人のデータで、かつ自分が管理者でない場合は何も出さない
            $view .= '<span style="color: #ccc; font-size: 0.8rem;">-</span>';
        }
        
        $view .= '</td>';
        $view .= '</tr>';
    }
}
?>




<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ラウンド一覧 | ゴルフスコア管理</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .header { background: #2c3e50; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .main-container { padding: 20px; max-width: 1000px; margin: auto; }
        .stats-grid { display: flex; gap: 15px; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; }
        .table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .table th { background: #f8f9fa; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 0.8rem; border: 1px solid #e74c3c; padding: 3px 8px; border-radius: 4px; }
    </style>
</head>
<body>

<header class="header">
    <div>
        <strong>⛳️ ゴルフスコア管理</strong>
        <a href="index.php"><i class="fas fa-plus"></i> 登録</a>
        <a href="select.php"><i class="fas fa-list"></i> My Page</a>
    </div>
    <div>
        <span>ようこそ <?= h($user_name) ?> さん</span>
        <a href="logout.php" onclick="return confirm('ログアウトしますか？')"><i class="fas fa-sign-out-alt"></i> ログアウト</a>
    </div>
</header>

<main class="main-container">

    <?php if ($kanri_flg == 0) : ?>
        <div class="stats-grid">
            <div class="card" style="border-left: 5px solid #e67e22;">
                <small>BEST SCORE</small>
                <div style="font-size: 2rem; color: #e67e22; font-weight: bold;"><?= h($best_score) ?></div>
            </div>
            <div class="card" style="border-left: 5px solid #3498db;">
                <small>AVERAGE</small>
                <div style="font-size: 2rem; color: #3498db; font-weight: bold;"><?= h($avg_score) ?></div>
            </div>
        </div>
        <div class="card" style="margin-bottom: 30px;">
            <canvas id="scoreChart" height="100"></canvas>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('scoreChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?= $json_labels ?>,
                    datasets: [{
                        label: 'スコア推移（過去6回）',
                        data: <?= $json_data ?>,
                        borderColor: '#3498db',
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(52, 152, 219, 0.1)'
                    }]
                },
                options: { scales: { y: { reverse: true } } }
            });
        </script>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>日付</th>
                <?php if ($kanri_flg == 1) : ?><th>登録者</th><?php endif; ?>
                <th>場所</th>
                <th>天気</th>
                <th>スコア</th>
                <th>メモ</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?= $view ?>
        </tbody>
    </table>

</main>
</body>
</html>