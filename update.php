<?php
// 1. POSTデータ取得
$name       = $_POST["name"];
$title      = $_POST["title"];
$story      = $_POST["story"];
$philosophy = $_POST["philosophy"];
$id         = $_POST["id"]; // hiddenで送られたid

// 2. DB接続
include("function.php");
$pdo = db_conn();

// 3. 更新SQL作成
$sql = "UPDATE erapro SET name=:name, title=:title, story=:story, philosophy=:philosophy WHERE id=:id";

$stmt = $pdo->prepare($sql);

// 4. バインド変数設定
$stmt->bindValue(':name',       $name,       PDO::PARAM_STR);
$stmt->bindValue(':title',      $title,      PDO::PARAM_STR);
$stmt->bindValue(':story',      $story,      PDO::PARAM_STR);
$stmt->bindValue(':philosophy', $philosophy, PDO::PARAM_STR);
$stmt->bindValue(':id',         $id,         PDO::PARAM_INT); // idは数値

// 5. 実行
$status = $stmt->execute();

// 6. 処理後
if($status==false){
    sql_error($stmt);
}else{
    // 更新完了したら一覧画面に戻る
    redirect("select.php");
}
?>





