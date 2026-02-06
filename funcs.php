<?php
//XSS対応（ echoする場所で使用！）
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}


//⭐️DB接続を関数化、他で使えるようにする⭐️

function db_conn(){
    //⭐️ローカル環境
    // try {
    //      $db_name = 'gs_db_kadai_04';   //データベース名
    //      $db_id   = 'root';             //アカウント名
    //      $db_pw   = '';                 //パスワード（XAMPは空欄）
    //      $db_host = 'localhost';        //DBホスト
    //      $pdo = new PDO('mysql:dbname=' . $db_name . ';charset=utf8;host=' . $db_host, $db_id, $db_pw);
    //      return $pdo;  //returnで呼び出し元に$pdoを返す
    // } catch (PDOException $e) {
    //     exit('DB Connection Error:' . $e->getMessage());
    // }

    // //⭐️本番環境
    try {
         $db_name = 'gs-snowboar58_golf_round_04';       //（入力）データベース名
         $db_id   = 'gs-snowboar58_golf_round_04';      //（入力）ユーザー名(さくらサーバはDB名と同一)
         $db_pw   = '_qwerty2020';      //（入力）パスワード
         $db_host = 'mysql3112.db.sakura.ne.jp';      //（入力）サーバー名 mysqlXXXX.db.sakura.ne.jp'
         $pdo = new PDO('mysql:dbname=' . $db_name . ';charset=utf8;host=' . $db_host, $db_id, $db_pw);
         return $pdo;
        } catch (PDOException $e) {
        exit('DB Connection Error:' . $e->getMessage());
    }

}



// SQLエラー関数：sql_error($stmt)
function sql_error($stmt)
{
    $error = $stmt->errorInfo();
    exit('SQLError:' . print_r($error, true));
}

// リダイレクト関数: redirect($file_name)
function redirect($file_name)
{
    header('Location: ' . $file_name);
    exit();
}


// ログインチェク処理 loginCheck()
// //ログイン状態のチェックをしている部分 関数化できるのでFncs.phpへ
function loginCheck() {
   if (!isset($_SESSION['chk_ssid']) || $_SESSION['chk_ssid'] !== session_id()) {
    header('Location: login.php?error=2');
    exit();
    } else {
        session_regenerate_id(true);
        $_SESSION['chk_ssid'] = session_id();
    }
}