<?php
require_once('funcs.php');


// 1. POSTデータ取得
$name      = $_POST["name"];
$lid       = $_POST["lid"];
$lpw       = $_POST["lpw"];
$kanri_flg = $_POST["kanri_flg"];

// 2. パスワードをハッシュ化
$hlpw = password_hash($lpw, PASSWORD_DEFAULT);

// 3. DB接続
$pdo = db_conn();

// 4. SQL作成（スコア関連は初期値を入れる）
$sql = "INSERT INTO gs_db_kadai_ques04(id, name, lid, lpw, kanri_flg, day, place, weather, score, memo, indate) 
        VALUES(NULL, :name, :lid, :lpw, :kanri_flg, sysdate(), '', '', 0, '', sysdate())";
$stmt = $pdo->prepare($sql);

// 5. バインド変数
$stmt->bindValue(':name',      $name,      PDO::PARAM_STR);
$stmt->bindValue(':lid',       $lid,       PDO::PARAM_STR);
$stmt->bindValue(':lpw',       $hlpw,      PDO::PARAM_STR);
$stmt->bindValue(':kanri_flg', $kanri_flg, PDO::PARAM_INT);

// 6. 実行
$status = $stmt->execute();

if($status==false){
    $error = $stmt->errorInfo();
    exit("ErrorMessage:".$error[2]);
}else{
    header("Location: login.php?success=1");
    exit();
}




