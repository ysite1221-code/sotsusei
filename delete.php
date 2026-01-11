<?php
// 1. GETでidを取得
$id = $_GET["id"];

// 2. DB接続
include("function.php");
$pdo = db_conn();

// 3. 削除SQL作成
// 特定のidのデータだけを削除する（WHEREを忘れると全消去になるので注意！）
$sql = "DELETE FROM erapro WHERE id=:id";
$stmt = $pdo->prepare($sql);

// 4. バインド変数設定
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

// 5. 実行
$status = $stmt->execute();

// 6. 処理後
if ($status == false) {
    sql_error($stmt);
} else {
    // 削除完了したら一覧画面に戻る
    redirect("select.php");
}
?>