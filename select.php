<?php
// 1. DB接続
include("function.php");
$pdo = db_conn();

// 2. データ取得SQL作成
$sql = "SELECT * FROM erapro";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

// 3. データ表示
$view = "";
if ($status == false) {
    sql_error($stmt);
} else {
    // データを一行ずつ取得して $r に入れる
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $view .= '<div class="card">';
        
        $view .= '<div class="card-header">';
        $view .= '<h3 class="name">' . h($r["name"]) . '</h3>';
        $view .= '<p class="title">' . h($r["title"]) . '</p>';
        $view .= '</div>';
        
        $view .= '<div class="card-body">';
        $view .= '<p class="label">My Story:</p>';
        $view .= '<p class="story">' . h($r["story"]) . '</p>';
        $view .= '</div>';

        $view .= '<div class="card-footer">';
        // 更新ボタン（鉛筆マーク的な意味合い）
        $view .= '<a href="detail.php?id=' . $r["id"] . '" class="btn-edit">編集（更新）</a>';
        // 削除ボタン（ゴミ箱的な意味合い）
        $view .= '<a href="delete.php?id=' . $r["id"] . '" class="btn-delete">削除</a>';
        $view .= '</div>';
        
        $view .= '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERAPRO - Professionals List</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    
</head>
<body>

    <div class="main-container" style="max-width: 1000px;">
        <header class="header">
            <h1 class="logo">ERAPRO</h1>
            <p class="tagline">登録プロフェッショナル一覧</p>
        </header>

        <div class="link-container" style="text-align: right; margin-bottom: 20px;">
            <a href="index.php" class="btn-primary" style="padding: 10px 20px; text-decoration: none;">+ 新規登録</a>
        </div>

        <div class="card-list">
            <?= $view ?>
        </div>
    </div>

</body>
</html>