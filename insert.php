<?php
session_start();
require_once('funcs.php');
loginCheck();

// 1. POSTデータ取得
$name    = $_SESSION["name"];
$place   = $_POST["place"];
$day     = $_POST["day"];
$weather = $_POST["weather"];
$memo    = $_POST["memo"];

// 18ホール分のスコア取得と合計計算
$holes = [];
$out_total = 0;
$in_total  = 0;

for ($i = 1; $i <= 18; $i++) {
    $val = isset($_POST["hole_$i"]) ? (int)$_POST["hole_$i"] : 0;
    $holes[$i] = $val;
    if ($i <= 9) { $out_total += $val; } else { $in_total += $val; }
}

// 全体スコア
$score = (!empty($_POST["score"])) ? (int)$_POST["score"] : ($out_total + $in_total);

// 2. DB接続
$pdo = db_conn();

try {
    // トランザクション開始
    $pdo->beginTransaction();

    // --- 処理A: 基本情報の保存 (gs_db_kadai_ques04) ---
    // ※こちらからはホールごとのカラムを削除し、スッキリさせます
    $sql1 = "INSERT INTO gs_db_kadai_ques04(id, name, place, day, weather, score, memo, indate) 
             VALUES(NULL, :name, :place, :day, :weather, :score, :memo, sysdate())";
    
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->bindValue(':name',    $name,    PDO::PARAM_STR);
    $stmt1->bindValue(':place',   $place,   PDO::PARAM_STR);
    $stmt1->bindValue(':day',     $day,     PDO::PARAM_STR);
    $stmt1->bindValue(':weather', $weather, PDO::PARAM_STR);
    $stmt1->bindValue(':score',   $score,   PDO::PARAM_INT);
    $stmt1->bindValue(':memo',    $memo,    PDO::PARAM_STR);
    $stmt1->execute();

    // ⭐️今保存したデータのIDを取得（これが round_id になる）
    $round_id = $pdo->lastInsertId();

    // --- 処理B: ホールスコアの保存 (r_score) ---
    // SQLを組み立てる（round_id を忘れずに！）
    $sql2 = "INSERT INTO r_score (
                round_id, hole_1, hole_2, hole_3, hole_4, hole_5, hole_6, 
                hole_7, hole_8, hole_9, hole_10, hole_11, hole_12, 
                hole_13, hole_14, hole_15, hole_16, hole_17, hole_18, 
                out_total, in_total
            ) VALUES (
                :round_id, :h1, :h2, :h3, :h4, :h5, :h6, 
                :h7, :h8, :h9, :h10, :h11, :h12, 
                :h13, :h14, :h15, :h16, :h17, :h18, 
                :out_total, :in_total
            )";

    $stmt2 = $pdo->prepare($sql2);
    $stmt2->bindValue(':round_id', $round_id, PDO::PARAM_INT);
    $stmt2->bindValue(':out_total', $out_total, PDO::PARAM_INT);
    $stmt2->bindValue(':in_total',  $in_total,  PDO::PARAM_INT);

    for ($i = 1; $i <= 18; $i++) {
        $stmt2->bindValue(":h$i", $holes[$i], PDO::PARAM_INT);
    }
    $stmt2->execute();

    // 両方成功したのでコミット（確定）
    $pdo->commit();

} catch (PDOException $e) {
    // どちらかで失敗したらロールバック（全て取り消し）
    $pdo->rollBack();
    exit('SQLError:' . $e->getMessage());
}

// 6. 終了処理
header("Location: select.php");
exit();