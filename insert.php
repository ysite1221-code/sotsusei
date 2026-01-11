<?php
// 1. POSTデータ取得
$name       = $_POST["name"];
$title      = $_POST["title"];
$story      = $_POST["story"];
$philosophy = $_POST["philosophy"];

// 2. DB接続
include("function.php");
$pdo = db_conn();

// 3. データ登録SQL作成
$sql = "INSERT INTO erapro(name, title, story, philosophy, indate)VALUES(:name, :title, :story, :philosophy, sysdate())";


$stmt = $pdo->prepare($sql);

// 4. バインド変数設定
$stmt->bindValue(':name',       $name,       PDO::PARAM_STR);
$stmt->bindValue(':title',      $title,      PDO::PARAM_STR);
$stmt->bindValue(':story',      $story,      PDO::PARAM_STR);
$stmt->bindValue(':philosophy', $philosophy, PDO::PARAM_STR);

// 5. 実行
$status = $stmt->execute();

// 6. データ登録処理後
if($status==false){
    sql_error($stmt);
}else{
    redirect("index.php");
}
?>