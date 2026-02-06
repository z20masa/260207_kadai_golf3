<?php

session_start();
require_once('funcs.php');

//POST値を受け取る
$lid = $_POST['lid'];
$lpw = $_POST['lpw'];

//1.  DB接続します
$pdo = db_conn();

//2. データ登録SQL作成
// gs_user_tableに、IDとWPがあるか確認する。
// $stmt = $pdo->prepare('SELECT * FROM gs_db_kadai_ques04 WHERE lid = :lid AND lpw = :lpw');
$stmt = $pdo->prepare('SELECT * FROM gs_db_kadai_ques04 WHERE lid = :lid');
$stmt->bindValue(':lid', $lid, PDO::PARAM_STR);
// $stmt->bindValue(':lpw', $lpw, PDO::PARAM_STR);
$status = $stmt->execute();

//3. SQL実行時にエラーがある場合STOP
if($status === false){
    sql_error($stmt);
}

//4. 抽出データ数を取得
$val = $stmt->fetch();



// パスワード照合
//$valがfalseでない（ユーザーが存在する）かつPWが一致するか？
if ($val && password_verify($lpw, $val['lpw'])) {
    session_regenerate_id(true);  
    // Login成功時 該当レコードがあればSESSIONに値を代入
    $_SESSION['chk_ssid'] = session_id();
    $_SESSION['kanri_flg'] = $val['kanri_flg'];
    $_SESSION['name'] = $val['name']; // DBから取得したユーザー名

    header('Location: index.php?success=1');
} else {
    // Login失敗時
    header('Location: login.php?error=1');
}
    exit();