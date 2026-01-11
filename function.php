<?php
// XSS対応
function h($str){
    return htmlspecialchars($str, ENT_QUOTES);
}

// DB接続関数
function db_conn(){
    try {
        $db_name = '****';  //Name
        $db_id   = '****';  //ID
        $db_pw   = '****';          // PW
        $db_host = '****.db.sakura.ne.jp'; // さくら

        return new PDO('mysql:dbname='.$db_name.';charset=utf8;host='.$db_host, $db_id, $db_pw);
    } catch (PDOException $e) {
        exit('DB Connection Error:'.$e->getMessage());
    }
}

// SQLエラー関数
function sql_error($stmt){
    $error = $stmt->errorInfo();
    exit("SQLError:".$error[2]);
}

// リダイレクト関数
function redirect($file_name){
    header("Location: ".$file_name);
    exit();
}
?>